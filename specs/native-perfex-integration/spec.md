# Feature Spec — Native Perfex Integration

## Purpose

Make Vault feel first-party across the Perfex admin and client experience rather than forcing users into a standalone module page.

## Customer tab

Sections:
- summary/readiness counts
- Needs Access / Pending
- active access grouped by template category
- requests
- linked projects/entities
- recent safe activity

Actions:
- Request Access
- Attach Access Pack
- Add Entry (staff)
- Associate Existing
- Request Update

## Contact integration

- request recipient picker lists active contacts
- Vault contact permission management is contextual to the customer
- indicate whether contact can respond/view provided/shared access
- never infer durable identity from email alone

## Project tab

“Access” or “Vault” tab shows:
- required checklist
- readiness percentage
- fulfilled entries
- pending requests
- request missing access
- link existing access
- access-review CTA when project closing/handoff begins

Project close does not auto-delete/revoke shared credentials.

## Client portal

Navigation: Vault. Dashboard attention item when requests outstanding.

Portal sections:
- Needs your attention
- Requests
- Access I provided
- Access shared with me
- History/status

No admin tables. Use card/checklist/detail views appropriate to mobile.

## Email templates and merge fields

All lifecycle mail classes use Perfex native templates. Safe merge fields:
- contact/customer names
- request URL/button/expiry/status/count
- outstanding item names
- project/context label
- requester name
- portal/admin deep link

No secret fields are registered as merge fields.

## Notifications/activity

Use native Perfex in-app notifications for meaningful attention events. Customer/project activity receives safe messages such as request sent/completed, entry updated, association created, rotation required. No secret material.

## Settings
Setup → Settings → Vault. Operational dashboard links to settings but does not duplicate settings forms.

## Cron
- request expiration/reminders
- entry expiry/rotation evaluation
- retention cleanup
- optional update check

## Acceptance
- common workflow from project to request to client completion requires no navigation to global Vault except configuration/oversight;
- client portal is native/responsive;
- emails are editable/disableable Perfex templates;
- secrets never appear in merge/activity/notification text.
