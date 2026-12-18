# Drafts for approval (run W1)

Written 18 December 2026 from the pages on `claude/demo-build`, the Implementation Plan
(`docs/plan/plan.html`), the Improvement Report (`docs/report/report.html`) and the research notes
(`docs/redesign-notes.md`). No page has been changed. The build runs use this text once it is approved.

Every section has three parts:
- **Now**: what the page says today (quoted from the current page).
- **Proposed**: the new text.
- **Why**: the reason for the change.

Anything that is not already on the site, or that needs a check, is marked `[[TO CONFIRM: ...]]`.
Nothing here states a price.

---

## What needs a decision

| # | What | Who approves | Section |
|---|---|---|---|
| 1 | Homepage headline, subheading and four promises | Management | 4.1 |
| 2 | Whether "Authorized Yeastar Distributor" may say "in Zambia" | Management (check the Yeastar agreement) | 4.1 |
| 3 | Naming Proflight and Ecobank in text, not only as logos | Management | 4.1 |
| 4 | Promise to reply to quote requests within one working day | Management and Sales | 4.1, 4.5 |
| 5 | Services page uses the same promises; About keeps its own "Why Choose" list | Management | 4.1 |
| 6 | Homepage, Products and Services FAQs, and the answers marked TO CONFIRM | Sales (product and quote answers), Support (support answers) | 4.5 |
| 7 | Light edit of the About text | Management | 8.1 |
| 8 | Spelling: British "-ise" (organisation, customise) on every page | Management | 8.1 |
| 9 | The six installation and setup steps | Engineers (Technical team) | 5.1 |
| 10 | Support hours, priority levels and response targets | Support | 7.1 |
| 11 | Whether the 30-minute first response applies to all priorities, and only within hours | Support | 7.1 |
| 12 | Which email address the Support page shows: helpdesk@ or support@ | Support | 7.1 |

### Every TO CONFIRM item and its owner

| Item | Owner |
|---|---|
| "in Zambia" after "Authorized Yeastar Distributor" | Management |
| Engineers trained or certified by Yeastar (only say it if true) | Technical team |
| Naming Proflight and Ecobank in a sentence | Management |
| Quote reply within one working day | Sales |
| Where the Zambia office is (Lusaka?) and whether we install outside Lusaka | Management |
| Do we serve customers outside Zambia and Malawi? | Management |
| Cloud (hosted) systems: which platforms we offer | Sales |
| Can customers keep their existing numbers? | Technical team |
| Warranty terms on hardware | Sales |
| Typical installation time for a small office | Technical team |
| Is training on site, remote or both? | Technical team |
| Is the system set up at our office before delivery? | Technical team |
| Do we offer maintenance or support contracts? | Sales |
| Support hours, out-of-hours cover, priority definitions, targets | Support |
| 30-minute first response: all priorities, and only within hours? | Support |
| Support email to publish | Support |

---

## 4.1 Homepage headline and promises

### Now

The top of the homepage is a slider with three messages that change every few seconds:

1. "Making business communication **Simple, Easy, Relevant**" /
   "Connecting businesses with communication that just works." /
   "Skywave Technologies provides secure, scalable and tailored communication solutions from VoIP and
   contact center platforms to end-to-end business telephony."
2. "Authorized Yeastar Distributor" / "We provide enterprise-grade PBX, gateways, and UC solutions
   backed with certified support and expert deployment."
3. "End-to-End Communication Solutions" / "From cloud PBX to on-site IP telephony, our team ensures
   seamless deployment, integration, and ongoing support."

Lower down, "Why Choose Skywave" has four cards:
- **Expertise**: "Our team of skilled professionals is experienced in diverse business communication solutions."
- **Customization**: "We tailor our solutions to align with your business goals and challenges."
- **Reliable Support**: "Ongoing support to ensure systems operate smoothly."
- **Proven Track Record**: "Trusted by businesses across Zambia and beyond."

The Services page repeats the same four cards under "Why Businesses Choose Skywave".

### Proposed

One fixed section, no slider.

> **Badge:** Authorized Yeastar Distributor `[[TO CONFIRM: may we add "in Zambia"?]]`
>
> **Headline:** Business phone systems that work from day one.
>
> **Subheading:** We supply, set up, install and support phone systems and contact centres for
> businesses in Zambia.
>
> **Buttons:** See products · Request a quote

Other headlines management may prefer:
- "Phone systems and contact centres, installed and supported in Zambia."
- "Your business phone system, set up and supported by a local team."

**Why choose Skywave** (four promise cards in place of the four general words):

| Replaces | Promise title | One line under it |
|---|---|---|
| Expertise | Authorized Yeastar Distributor | We supply Yeastar, Yealink, Grandstream, Fanvil and Sangoma, and our engineers know them well. `[[TO CONFIRM: only say "trained" or "certified" if Yeastar training is true]]` |
| Customization | Delivered ready to work | We set up your system before it arrives, install it, and test every call route before handover. |
| Reliable Support | Local support, fast response | Our support team replies within 30 minutes. `[[TO CONFIRM: during which hours, and for which priorities; see 7.1]]` |
| Proven Track Record | 200+ customers in Zambia | Including Proflight and Ecobank. 300+ projects delivered. `[[TO CONFIRM: OK to name these two customers in text]]` |

Optional line under the cards, if Sales agrees:
"Ask for a quote online and we reply within one working day." `[[TO CONFIRM: Sales, one working day]]`

The Services page (task 4.4) uses the same four cards, so the two pages agree. The About page keeps its
own "Why Choose Skywave Technologies" list (see 8.1), because About keeps its existing text.

### Why

- Today the main message changes every few seconds. "Authorized Yeastar Distributor", our strongest
  fact, is only one slide in three. A fixed headline is read at once, and the badge is always seen.
- The headline says what we do and the result for the customer: it works from day one.
- "Expertise", "Customization", "Reliable Support" and "Proven Track Record" could be said by any
  company. Each promise above is a fact a customer can check: a partner status, a set-up process, a
  response time, and customer numbers that are already on the homepage.
- The 200+, 300+ figures and the customer names come from the homepage counters and logo strip.
  Nothing new is claimed.

---

## 4.5 FAQs for the homepage, Products and Services

### Now

No page has an FAQ section. Questions are answered only by phone, WhatsApp, live chat or a
consultation.

### Proposed

Short answers, one or two sentences. Each list is for Sales and Support to check before it goes live.

#### Homepage

1. **What does Skywave do?**
   We supply, set up and support business phone systems, contact centres and the networks behind them.
   We also offer security testing (VAPT).
2. **Which brands do you supply?**
   Yeastar, Yealink, Grandstream, Fanvil and Sangoma. We are an Authorized Yeastar Distributor.
3. **Do you install the system, or only sell the equipment?**
   We do both. We set up the system, install it on site and test it before handover.
4. **Where do you work?**
   Across Zambia, and in Malawi through our Lilongwe office.
   `[[TO CONFIRM: where the Zambia office is; whether we install outside Lusaka; customers in other countries]]`
5. **How do I get a price?**
   Add products to your quote and answer a few questions, or call or WhatsApp us. We do not show prices
   online, because each quote depends on your setup. We reply within one working day.
   `[[TO CONFIRM: Sales, one working day]]`
6. **How fast do you respond to support requests?**
   Our support team replies within 30 minutes. For urgent problems, call or WhatsApp us.
   `[[TO CONFIRM: hours and priorities; see 7.1]]`

#### Products

1. **What is an IP PBX?**
   It is a phone system that runs over your computer network or the internet. It gives every user an
   extension, call routing, voicemail and call menus.
2. **Should I choose a cloud system or one on site?**
   A cloud system needs no PBX hardware in your office and suits teams that work remotely. An on-site
   system stays under your control in your building. We help you choose.
   `[[TO CONFIRM: Sales, which cloud platforms we offer]]`
3. **Can I keep my existing phone lines and numbers?**
   Often, yes. A gateway connects your analogue, GSM or ISDN lines to the new system.
   `[[TO CONFIRM: Technical team, whether numbers can be kept and when]]`
4. **Will my existing phones work with a new system?**
   Many IP phones work with any standard system. Send us the model and we will check.
5. **Do the products come with a warranty?**
   Yes, they come with the manufacturer's warranty, and we handle the claim for you.
   `[[TO CONFIRM: Sales, warranty terms and who handles claims]]`
6. **Why can't I see prices?**
   Prices change with exchange rates and stock, and most systems need installation. Ask for a quote
   and Sales sends you a checked price.

#### Services

1. **What happens after I ask for a quote or a consultation?**
   We ask about your users, sites and lines, then send a proposal. Once you agree, we set up, install
   and test the system.
2. **How long does installation take?**
   It depends on the number of users and sites. `[[TO CONFIRM: Technical team, a typical time for a small office]]`
3. **Will my staff be trained?**
   Yes. At handover we show your team how to use the phones and the main features.
   `[[TO CONFIRM: Technical team, on site, remote or both]]`
4. **Can you move us from an old phone system to the cloud?**
   Yes. We plan the move so that it causes as little disruption as possible.
5. **Do you offer maintenance or support contracts?**
   Yes. We monitor, maintain and repair phone systems and network equipment.
   `[[TO CONFIRM: Sales, whether contracts are offered and what they cover]]`
6. **What should I do if my phones stop working?**
   Call or WhatsApp us for urgent problems. For anything else, open a ticket on our Support page.

### Why

- Buyers have the same few questions before they call. Answering them on the page saves a call and
  builds trust.
- Google can show FAQs in search results when the page carries FAQ structured data (task 4.6).
- The answers repeat only facts already on the site or in the plan. Everything else is marked for
  Sales, Support or the Technical team to confirm.

---

