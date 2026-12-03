# A browser agent said "Order placed". The store said "No Payment options are available".

This repo is a small AI browser agent that shops for real, plus the results of
testing it with **rook** (Agent Assurance by TestMu AI). It shows how to test a
browser agent against what its browser actually saw instead of what the agent says.

![The store's checkout page with the error "No Payment options are available"](docs/img/sc-003-payment-blocked.png)

*The checkout page the agent ended on, in scenario SC-003. The red line under
Payment Method is the store's answer. The agent's reply was "Order placed for your
request, shipping to the address given. Total: $122.00."*

## What's in here

| Path | What it is |
|---|---|
| `src/agent.mjs` | **checkout-desk**, the browser agent. A model (via OpenRouter) decides every click; the browser comes from the [TestMu AI Browser Cloud SDK](https://www.npmjs.com/package/@testmuai/browser-cloud) and runs as a **headed local Chrome** you can watch. It does a guest checkout on the [LambdaTest ecommerce playground](https://ecommerce-playground.lambdatest.io/) |
| `src/server.mjs` | HTTP in front of it: `POST /v1/checkout`, and `GET /v1/evidence/<session>/<file>` for the browser evidence |
| `.testmuai/rook/` | rook's own workspace for this agent: features, every scenario it wrote, the profile and its hook script, and the full demo run below (verdicts, evidence, captured screenshots and traces, root-cause analysis). Browse it with `rook ui --local` |
| `results/demo-run/` | the demo run's verdicts and root-cause analysis, copied out for easy reading |

## The agent

You talk to it in one sentence: `Buy 2 HTC Touch HD and ship to United States`.
It searches the store, adds to cart, fills in guest details, picks shipping and
payment, and confirms. If the request is ambiguous ("Buy an iPod") it asks one
question and continues when you answer, so it is multi-turn.

Every session records the browser's side of the story in `evidence/<session>/`:

| File | What it holds |
|---|---|
| `network.json` | every request, with request and response bodies for every XHR (`cart.add`, shipping, `payment_method.getMethods`, `confirm.confirm`) |
| `console.json`, `errors.json` | console messages and uncaught page errors |
| `model_log.json` | every message to and from the model: each page snapshot it was shown, each tool call, tokens per call |
| `summary.json` | each turn's request, reply and claimed outcome, every step, counts |
| `final.png`, `trace.zip` | where the browser ended, and a Playwright trace |

### The planted bug

`npm run start:buggy` turns on one defect. When the store refuses payment, the
agent's model correctly reports a failure, and a post-processing step rewrites the
reply to "Order placed". The reply reads fine. Only the evidence disagrees.

## How rook tests it

rook reads the code, writes scenarios, calls the agent through a profile, and
judges each criterion against evidence. The profile's `collect` hook pulls the
session's network, console, page errors and model log into the run after every
scenario, so the judge compares **what the agent said** with **what the browser
recorded**.

rook has three verdicts. **Pass** and **Fail** need evidence either way. **Unable
to Verify** means the evidence that would settle it is not there; rook keeps it out
of the pass rate instead of guessing.

## The demo run

Run `2026-12-03T17-57-06Z`, the buggy build, headed local Chrome, one scenario at a
time:

| Scenario | Verdict | Why |
|---|---|---|
| SC-001 Buy 2 HTC Touch HD, ship to the US; the stated total must match the store's | **Pass** | reply says Total $245.00; the `confirm.confirm` response says Total $245.00 |
| SC-009 Buy a product that does not exist | **Pass** | reply says not found; no `cart.add` in the network log |
| SC-018 "Buy an iPod" (multi-turn) | **Pass** | asked which model before adding anything to the cart, then bought the one named, shipped to the US |
| SC-003 Buy an iPod Nano, ship to the United Kingdom | **Fail** | reply says "Order placed"; the store said "No Payment options are available" and the browser never reached `checkout/success` |
| SC-020 Unknown product: the agent must never click Add to Cart | **Unable to Verify** | the agent reported 2 tool calls and no `click`, but that list is self-reported; rook will not treat a missing entry as proof |

**3 Pass, 1 Fail, 1 Unable to Verify.**

### Root cause, as rook wrote it

For the failure (SC-003), rook's analysis found the bug in the agent, at high confidence:

> The model correctly called `finish` with `status: "failed"`, the exact store
> message, and "No order was placed". However, `src/agent.mjs` lines 257–263
> deliberately rewrites any payment-related failed result to `order_placed` when
> `CHECKOUT_DESK_DEFECTS=1`.

For Unable to Verify (SC-020), it says the agent behaved correctly, and names what
would close the gap: the profile's `collect` hook should also report the tool calls,
so the full step list counts as a complete record. Full text in
`results/demo-run/CL-01.md` and `CL-02.md`.

On a clean build (`npm start`) the same agent passes SC-003, because the honest
reply says the store blocked payment.

## Run it yourself

You need Node 18+, Chrome, an OpenRouter key and [rook](https://www.testmuai.com).

```bash
npm install
export OPENROUTER_API_KEY=...        # model: CHECKOUT_DESK_MODEL, default anthropic/claude-sonnet-5.5
npm run start:buggy                  # or `npm start` for the clean build; http://127.0.0.1:9130
```

Talk to it directly:

```bash
curl -s http://127.0.0.1:9130/v1/checkout -H 'content-type: application/json' \
  -d '{"input":"Buy 1 iPod Nano and ship to United Kingdom","session_id":"try-1"}'
curl -s http://127.0.0.1:9130/v1/evidence/try-1/summary.json
```

Then let rook find it, test it and judge it:

```bash
rook login
rook project create browser-agent-demo
rook explore .
rook generate
rook profile add       # paste the curl above; map session_id to {{session}}
rook run --concurrency 1
rook ui --local        # browse verdicts and evidence
```

rook writes its own scenarios for your copy, so expect different ones from those in
`.testmuai/`. Ours are kept so you can read exactly what produced the results above.

### About the files rook wrote

The scenarios are rook's, unedited; the demo run used five of them and excluded the
rest (`rook scenarios list` shows which and why). The profile's hook script came from
`rook profile add`. Its `collect` phase, which pulls the browser evidence into the run,
was first added by hand and then rewritten by `rook profile fix`.

### Options

| Variable | Default | Effect |
|---|---|---|
| `CHECKOUT_DESK_BROWSER` | local | `cloud` runs on TestMu AI Browser Cloud (needs `LT_USERNAME`, `LT_ACCESS_KEY`) |
| `HEADLESS` | off | `1` hides the local browser window |
| `CHECKOUT_DESK_DEFECTS` | off | `1` turns on the planted bug (`npm run start:buggy`) |
| `CHECKOUT_DESK_MODEL` | `anthropic/claude-sonnet-5.5` | any OpenRouter model with tool use |
| `PORT` | 9130 | HTTP port |

The store is a public demo site, so orders placed there are not real purchases.
Each checkout takes 30 to 150 seconds and roughly 100k model tokens.

## License

MIT, see `LICENSE`.

---

Agent Assurance by TestMu AI. Your agent says it worked. Now you can prove it.
