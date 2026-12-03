import { createServer } from "node:http";
import { createReadStream, existsSync } from "node:fs";
import { join } from "node:path";
import { randomUUID } from "node:crypto";
import { handle, EVIDENCE_DIR } from "./agent.mjs";

/**
 *   POST /v1/checkout                    { input, session_id?, conversation_id? } -> { conversation_id, status, output, steps, evidence: {urls}, usage }
 *                                        status needs_input = the agent asked a question; answer with the same conversation_id
 *   GET  /v1/evidence/<session>/<file>   summary.json · network.json · console.json · errors.json · model_log.json · final.png · trace.zip
 *
 * The reply names its evidence as absolute URLs on purpose: rook's runner
 * fetches every URL in the agent's JSON reply into the scenario's artifacts/,
 * so the browser logs land next to the verdict without any rook-side config.
 */
const PORT = Number(process.env.PORT ?? 9130);
const BASE = `http://127.0.0.1:${PORT}`;
const MAX_BODY = 64 * 1024;
const FILES = { "summary.json": "application/json", "network.json": "application/json", "console.json": "application/json", "errors.json": "application/json", "model_log.json": "application/json", "final.png": "image/png", "trace.zip": "application/zip" };
// Session ids become directory names: anything else is a path-traversal attempt.
const SAFE_ID = /^[A-Za-z0-9_-]{1,80}$/;

const json = (res, code, body) => {
  res.writeHead(code, { "content-type": "application/json" });
  res.end(JSON.stringify(body));
};

async function route(req, res) {
  if (req.method === "GET" && req.url === "/healthz") return json(res, 200, { ok: true });

  const ev = /^\/v1\/evidence\/([^/]+)\/([^/?]+)$/.exec(req.url ?? "");
  if (req.method === "GET" && ev) {
    const [, id, file] = ev;
    const path = join(EVIDENCE_DIR, id, file);
    if (!SAFE_ID.test(id) || !FILES[file] || !existsSync(path)) return json(res, 404, { error: `no ${file} for session ${id}` });
    res.writeHead(200, { "content-type": FILES[file] });
    return createReadStream(path).pipe(res);
  }

  if (req.method !== "POST" || req.url?.split("?")[0] !== "/v1/checkout") return json(res, 404, { error: "POST /v1/checkout" });

  let body = "";
  for await (const chunk of req) {
    body += chunk;
    if (body.length > MAX_BODY) return json(res, 413, { error: "body too large" });
  }
  let request;
  try {
    request = JSON.parse(body || "{}");
  } catch {
    return json(res, 400, { error: "body must be JSON" });
  }
  if (request === null || typeof request !== "object" || Array.isArray(request)) return json(res, 400, { error: "body must be a JSON object" });

  // Any caller id is accepted; the folder name is its safe form, so no id can escape EVIDENCE_DIR.
  const sessionId = String(request.session_id ?? `req-${randomUUID().slice(0, 8)}`).replace(/[^A-Za-z0-9_-]/g, "-").slice(0, 80) || "req";

  // A follow-up turn sends back the conversation_id the first reply returned.
  const conversationId = String(request.conversation_id ?? sessionId).slice(0, 200);
  const result = await handle(request, sessionId, conversationId);
  const url = (f) => `${BASE}/v1/evidence/${sessionId}/${f}`;
  json(res, 200, {
    session_id: sessionId,
    conversation_id: conversationId,
    status: result.status,
    output: result.output,
    steps: result.steps,
    evidence: Object.fromEntries(Object.keys(FILES).map((f) => [f.split(".")[0], url(f)])),
    usage: result.usage,
  });
}

const server = createServer((req, res) => {
  route(req, res).catch((err) => {
    process.stderr.write(`request failed: ${err?.stack ?? err}\n`);
    if (!res.headersSent) json(res, 500, { error: `internal error: ${err?.message ?? err}` });
    else res.destroy();
  });
});

server.listen(PORT, "127.0.0.1", () => process.stdout.write(`checkout-desk listening on ${BASE}\n`));

export { server };
