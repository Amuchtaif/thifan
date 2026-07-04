# Dashboard

## Mission

Create implementation-ready, token-driven UI guidance for Dashboard that is optimized for consistency, accessibility, and fast delivery across dashboard web app.

## Brand

- Product/brand: Dashboard
- URL: https://preview.tabler.io/
- Audience: authenticated users and operators
- Product surface: dashboard web app

## Style Foundations

- Visual style: structured, tokenized, content-first
- Main font style: `font.family.primary=Inter Var`, `font.family.stack=Inter Var, Inter, -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif`, `font.size.base=14px`, `font.weight.base=400`, `font.lineHeight.base=20px`
- Typography scale: `font.size.xs=12px`, `font.size.sm=14px`, `font.size.md=16px`, `font.size.lg=20px`, `font.size.xl=24px`
- Color palette: `color.text.primary=#374151`, `color.text.secondary=color(srgb 0.419608 0.447059 0.501961)`, `color.text.tertiary=#6b7280`, `color.surface.base=#000000`, `color.surface.muted=#ffffff`, `color.surface.raised=#f9fafb`, `color.surface.strong=#2fb344`, `color.border.default=#042045`
- Spacing scale: `space.1=4px`, `space.2=5px`, `space.3=8px`, `space.4=9px`, `space.5=12px`, `space.6=16px`, `space.7=20px`, `space.8=32px`
- Radius/shadow/motion tokens: `radius.xs=4px`, `radius.sm=6px`, `radius.md=8px` | `shadow.1=rgba(0, 0, 0, 0) 0px 0px 0px 9999px inset`, `shadow.2=rgba(31, 41, 55, 0.06) 0px 1px 1px 0px`, `shadow.3=rgba(31, 41, 55, 0.04) 0px 0px 4px 0px`, `shadow.4=rgba(0, 0, 0, 0.07) 0px 16px 24px 2px, rgba(0, 0, 0, 0.06) 0px 6px 30px 5px, rgba(0, 0, 0, 0.1) 0px 8px 10px -5px` | `motion.duration.instant=150ms`, `motion.duration.fast=300ms`

## Accessibility

- Target: WCAG 2.2 AA
- Keyboard-first interactions required.
- Focus-visible rules required.
- Contrast constraints required.

## Writing Tone

Concise, confident, implementation-focused.

## Rules: Do

- Use semantic tokens, not raw hex values, in component guidance.
- Every component must define states for default, hover, focus-visible, active, disabled, loading, and error.
- Component behavior should specify responsive and edge-case handling.
- Interactive components must document keyboard, pointer, and touch behavior.
- Accessibility acceptance criteria must be testable in implementation.

## Rules: Don't

- Do not allow low-contrast text or hidden focus indicators.
- Do not introduce one-off spacing or typography exceptions.
- Do not use ambiguous labels or non-descriptive actions.
- Do not ship component guidance without explicit state rules.

## Guideline Authoring Workflow

1. Restate design intent in one sentence.
2. Define foundations and semantic tokens.
3. Define component anatomy, variants, interactions, and state behavior.
4. Add accessibility acceptance criteria with pass/fail checks.
5. Add anti-patterns, migration notes, and edge-case handling.
6. End with a QA checklist.

## Required Output Structure

- Context and goals.
- Design tokens and foundations.
- Component-level rules (anatomy, variants, states, responsive behavior).
- Accessibility requirements and testable acceptance criteria.
- Content and tone standards with examples.
- Anti-patterns and prohibited implementations.
- QA checklist.

## Component Rule Expectations

- Include keyboard, pointer, and touch behavior.
- Include spacing and typography token requirements.
- Include long-content, overflow, and empty-state handling.
- Include known page component density: links (302), cards (74), inputs (53), buttons (35), lists (5), tables (5), navigation (2).

## Quality Gates

- Every non-negotiable rule must use "must".
- Every recommendation should use "should".
- Every accessibility rule must be testable in implementation.
- Teams should prefer system consistency over local visual exceptions.
