# Patrozen public website design

## Reference and intent
Reference: https://www.promfly.com/ and the supplied homepage, services, client and contact screenshots (19 December 2026). Firecrawl homepage inspection confirmed service discovery controls, prominent quotation form, technology section, service cards, client proof, FAQ and contact flow. The screenshots show a dark agency interface with bright accents and image-led sections. This implementation uses those structural ideas, not its branding, imagery, client testimonials, exact color palette, decorative effects or layout.

## Original Patrozen design
- Background #080912; surface #171827; borders #303147; text #f5f7fb; secondary #c0bfd1; lavender, rose and warm-peach highlight gradient with violet primary actions.
- System sans typography, high-contrast buttons, fluid headings, 1240px maximum desktop width, compact gutters and generous responsive spacing.
- Near-black header, asymmetric editorial hero with existing Patrozen workspace imagery and animated functional automation link, interactive solution selector, white enquiry panel, color-coded technology monograms, six photo-led services, business solution examples, delivery process, pricing, FAQ and footer.
- Services directory: functional category filters and crawlable links. Contact: enquiry form with project budget and notes persisted to the existing lead model. Portfolio: service-oriented examples, not invented client relationships.
- No copied Promfly assets, particle animation, client logos, reviews, certifications or performance statistics. Existing locally hosted Patrozen illustrations are reused; they are illustrative rather than team photos.
- Public website loads the dedicated agency stylesheet only. Admin/auth theme and existing routes are unchanged.
- Responsive layout adapts cards and columns; subtle hero ambience and entry animations respect reduced motion; service filters are progressive enhancement and all links remain available without JavaScript. Native POST remains as a fallback for enquiry submission; CSRF and existing rate limits are retained. Reduced-motion preference is respected.
- Deployment and browser QA: run Laravel view/config cache rebuild and inspect homepage, services, contact and portfolio on desktop/mobile; submit a real enquiry only with test consent and verify it in the lead dashboard. No production submission performed by this redesign.
