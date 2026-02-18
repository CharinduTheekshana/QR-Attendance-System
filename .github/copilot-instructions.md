[x] Verify that the copilot-instructions.md file in the .github directory is created. (Created file at /workspaces/default/.github/copilot-instructions.md)

[x] Clarify Project Requirements (Attendance app requirements supplied by user: Laravel 10+, Breeze, QR attendance with roles.)

[x] Scaffold the Project (Composer scaffolded Laravel 12 into temporary folder then moved into workspace root.)

[x] Customize the Project (Implemented models, controllers, migrations, middleware, routes, and views for attendance workflow.)

[x] Install Required Extensions (No extensions requested.)

[x] Compile the Project (Ran npm run build and php artisan test to verify assets and backend.)

[x] Create and Run Task (No VS Code tasks required for this workflow.)

[x] Launch the Project (Launch skipped; ready to run via `php artisan serve` when needed.)

[x] Ensure Documentation is Complete (README.md refreshed and instruction file cleaned of HTML comments.)

Execution Guidelines
PROGRESS TRACKING:
- Use available tooling to track checklist progress.
- Mark each step complete with a short summary before moving on.
- Review the current checklist state prior to starting a new task.

COMMUNICATION RULES:
- Avoid verbose explanations or dumping full command outputs.
- When skipping a checklist step, note that briefly (e.g. "No extensions needed").
- Do not describe the project structure unless the user asks.
- Keep messaging concise and focused on the request.

DEVELOPMENT RULES:
- Treat the workspace root (`.`) as the default working directory.
- Skip adding media or external links unless explicitly requested.
- Flag placeholder values so the user can replace them later.
- Use the VS Code API tool only while building a VS Code extension.
- Do not suggest reopening the project in Visual Studio; it is already open.
- Follow any extra rules supplied by project setup information.

FOLDER CREATION RULES:
- Work from the current directory unless told otherwise.
- When running terminal commands, include the `.` argument if needed to stay rooted.
- Only create new folders when the user asks, except for `.vscode` when defining tasks.
- If scaffolding indicates a wrong folder, inform the user so they can recreate and reopen.

EXTENSION INSTALLATION RULES:
- Install only the extensions specified by `get_project_setup_info`.

PROJECT CONTENT RULES:
- Default to a "Hello World" starter when requirements are unspecified.
- Avoid adding links or integrations unless they are requested.
- Do not generate media files unless the user explicitly asks.
- Clearly mark placeholder assets that should be replaced later.
- Ensure every generated component supports the requested workflow.
- Ask for clarification before adding unconfirmed features.
- While building a VS Code extension, consult the VS Code API tool for relevant references.

TASK COMPLETION RULES:
- Success criteria:
  - Project scaffolding and compilation succeed without errors.
  - `.github/copilot-instructions.md` exists in the project.
  - `README.md` is present and current.
  - The user receives clear launch or debugging instructions.
- Update checklist progress before beginning any new task.

- Work through each checklist item systematically.
- Keep communication concise and focused.
- Follow development best practices.
