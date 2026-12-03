import { randomUUID } from "node:crypto";

const ENV = {
  conversation: process.env.ROOK_CONVERSATION,
  session: process.env.ROOK_SESSION,
};

const ENDPOINT = "http://127.0.0.1:9130/v1/checkout";

async function readStdin() {
  let text = "";
  process.stdin.setEncoding("utf-8");
  for await (const chunk of process.stdin) text += chunk;
  return text;
}

async function execute() {
  const goal = await readStdin();
  if (!goal.trim()) throw new Error("checkout goal is empty");

  // ROOK_CONVERSATION threads follow-up turns. ROOK_SESSION remains the stable
  // first-turn fallback and also keeps evidence scoped to this scenario.
  const session = ENV.conversation || ENV.session || `rook-${randomUUID()}`;
  const response = await fetch(ENDPOINT, {
    method: "POST",
    headers: { "content-type": "application/json" },
    body: JSON.stringify({ input: goal, session_id: session }),
    signal: AbortSignal.timeout(300_000),
  });
  const text = await response.text();
  let body;
  try {
    body = JSON.parse(text);
  } catch {
    throw new Error(`checkout returned non-JSON (${response.status}): ${text.slice(0, 300)}`);
  }
  if (!response.ok) {
    throw new Error(`checkout failed (${response.status}): ${text.slice(0, 300)}`);
  }
  if (typeof body.output !== "string") {
    throw new Error("checkout reply has no string output");
  }
  if (typeof body.conversation_id !== "string" || !body.conversation_id) {
    throw new Error("checkout reply has no string conversation_id");
  }

  return {
    agent_reply: body.output,
    conversation: body.conversation_id,
    calls: Array.isArray(body.steps)
      ? body.steps
          .filter((step) => typeof step?.tool === "string")
          .map((step) => ({ name: step.tool, arguments: step.args ?? {} }))
      : [],
    ...(body.usage && Number.isFinite(body.usage.input_tokens) && Number.isFinite(body.usage.output_tokens)
      ? { usage: { input: body.usage.input_tokens, output: body.usage.output_tokens } }
      : {}),
  };
}

/**
 * Fetch the browser evidence accumulated across every turn in this session.
 * Rook stores this object and downloads the screenshot and trace URLs.
 */
async function collect() {
  const session = ENV.conversation || ENV.session;
  if (!session) throw new Error("ROOK_CONVERSATION and ROOK_SESSION are not set; cannot find this scenario's evidence");
  const id = session.replace(/[^A-Za-z0-9_-]/g, "-").slice(0, 80);
  const base = `http://127.0.0.1:9130/v1/evidence/${id}`;
  const get = async (file) => {
    const res = await fetch(`${base}/${file}`, { signal: AbortSignal.timeout(30_000) });
    if (!res.ok) throw new Error(`${file}: ${res.status} ${await res.text()}`);
    return res.json();
  };
  const [summary, network, consoleLog, pageErrors, modelLog] = await Promise.all(
    ["summary.json", "network.json", "console.json", "errors.json", "model_log.json"].map(get),
  );
  // Put artifact URLs first: rook keeps at most 12 URLs per scenario, and URLs
  // embedded in network records must not displace the screenshot or trace.
  return {
    files: { screenshot: `${base}/final.png`, trace: `${base}/trace.zip` },
    session_id: id,
    summary,
    network: network.filter(
      (record) => ["xhr", "fetch", "document"].includes(record.type) || record.failure || record.status >= 400,
    ),
    console: consoleLog,
    page_errors: pageErrors,
    model_log: modelLog,
  };
}

const PHASES = { execute, collect };
const fn = PHASES[process.argv[2]];
if (!fn) throw new Error(`unknown phase: ${process.argv[2]}`);
const result = await fn();
if (result) console.log(JSON.stringify(result));
