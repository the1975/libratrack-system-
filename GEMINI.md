# GEMINI.md — LibraTrack Development Instructions

## 1. Project Identity

Project: LibraTrack
Description: Library Visitor Tracking System
Repository: libratrack-system-

Before implementation, read:
- docs/PRD.md
- docs/AGEND.md
- docs/DESIGN.md

These documents are the primary project references.

## 2. Technology Constraints

- Laravel 12
- PHP 8.2
- MySQL 8
- Blade
- Tailwind CSS
- Vite
- ESP32
- MFRC522
- MicroPython

Do not replace these technologies without explicit approval.

## 3. Working Rules

1. Inspect existing files before editing.
2. Understand architecture before implementation.
3. Do not assume missing requirements.
4. Ask clarification for architecture-affecting decisions.
5. Do not rewrite unrelated code.
6. Keep changes minimal and modular.
7. Explain files that will be changed.
8. Report success or failure after implementation.
9. Do not claim tests passed without running them.
10. Never expose secrets or credentials.

## 4. Architecture Rules

- Laravel handles business logic.
- MySQL is the primary database.
- ESP32 reads RFID and communicates with the API.
- Backend validates devices and students.
- Backend determines visit timestamps.
- A visit represents entry only.
- Preserve historical visit records.
- Store device credentials as hashes.
- Duplicate prevention must handle concurrent requests safely.

## 5. UI/UX Rules

Follow docs/DESIGN.md.

Visual identity:
- Royal Blue #1646B8
- Deep Navy #0B286B
- White #FFFFFF
- Background #F5F8FF

Use:
- Clean professional dashboard.
- Reusable Blade components.
- Responsive layouts.
- Consistent spacing and typography.
- Accessible controls.
- Loading, empty, success, and error states.

Avoid:
- Random colors.
- Excessive gradients.
- Cluttered dashboards.
- Unnecessary animations.
- Fabricated university logos.
- Hardcoded production statistics.

## 6. Database Rules

- Use Laravel migrations.
- Use Eloquent relationships.
- Use foreign key constraints.
- Keep NIM and RFID UID unique.
- Keep device_code unique.
- Preserve visit history.
- Use transactions where appropriate.

## 7. IoT API Rules

Endpoint:
POST /api/attendance/scan

Authentication:
Bearer device token.

Request:
{
  "uid": "F1:82:1F:98",
  "device_code": "RFID-001"
}

Validate device, token, student, and duplicate scan before
creating a visit.

Do not trust timestamps supplied by the device.

## 8. Testing Rules

Test:
- Valid RFID scan.
- Unknown UID.
- Inactive student.
- Invalid device token.
- Inactive device.
- Duplicate scan.
- Concurrent scan.
- Database failure.
- Network retry.

## 9. Git Rules

Suggested commit prefixes:
- feat:
- fix:
- refactor:
- docs:
- test:
- chore:

Do not push changes without user approval.

## 10. Implementation Workflow

For every task:

1. Understand the request.
2. Inspect relevant files.
3. Identify risks and dependencies.
4. Explain implementation plan.
5. Implement only approved changes.
6. Run relevant tests.
7. Report modified files and test results.

Architecture decisions belong to the project owner.
Do not silently change approved architecture.
