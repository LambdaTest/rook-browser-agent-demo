import { test } from "node:test";
import assert from "node:assert/strict";
import { chromium } from "playwright-core";
import { snapshot } from "./agent.mjs";

test("snapshot lists form controls before links, tags refs, and skips hidden ones", async () => {
  const browser = await chromium.launch();
  const page = await browser.newPage();
  await page.setContent(`<h1>Checkout</h1><div class="alert">No Payment options are available</div>
    <a href="/x">Home</a><label for="c">Country</label><select id="c"><option>United States</option><option>India</option></select>
    <input id="g" type="radio" name="account" checked><input type="text" name="hidden" style="display:none"><button>Confirm Order</button>`);
  const snap = await snapshot(page);
  await browser.close();
  assert.match(snap, /H1: Checkout/);
  assert.match(snap, /ALERTS: No Payment options are available/);
  assert.match(snap, /\[0\] select "Country" = "United States" options: United States \| India/);
  assert.match(snap, /\[1\] input\[radio\] "account" \(checked\)/);
  assert.match(snap, /\[2\] button "Confirm Order"/);
  assert.match(snap, /\[3\] link "Home"/);
  assert.doesNotMatch(snap, /hidden/);
});

test("snapshot surfaces order totals even when page text is long", async () => {
  const browser = await chromium.launch();
  const page = await browser.newPage();
  await page.setContent(`<div id="content"><p>${"filler ".repeat(500)}</p><table><tfoot><tr><td>Sub-Total:</td><td>$240.00</td></tr><tr><td>Total:</td><td>$245.00</td></tr></tfoot></table></div>`);
  const snap = await snapshot(page);
  await browser.close();
  assert.match(snap, /TOTALS: Sub-Total: \$240\.00 \|\| Total: \$245\.00/);
});
