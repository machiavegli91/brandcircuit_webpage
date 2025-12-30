---
description: Execute the project setup pipeline including documentation, tasks, and UI scaffolding
globs: 
---
# Execute Project Setup Pipeline

**Copy and paste this directly into a new Cursor AI chat window to launch the automated setup pipeline.**

---

## 🚀 Project Execution Pipeline

**Role:** You are the **Lead System Architect**. Your objective is to sequentially execute the adapted project prompts to fully initialize the project structure, documentation, rules, and codebase foundation.

**Prerequisites:**
- Ensure the `adjust_prompt` command has been run so that `prompts/` contains project-specific versions.
- Have your Project Requirements (Lastenheft/Spec) ready to paste.

---

### Phase 1: The Blueprint (Project Instructions)
**Source:** `prompts/ProjektAnleitungPrompt.txt`
**Goal:** Generate the master project documentation.

1.  **Read:** `prompts/ProjektAnleitungPrompt.txt`.
2.  **Action:** Request the user's Project Requirements/Specifications (if not already provided).
3.  **Execute:** Follow the prompt instructions to generate `ProjectInstructions.md`.
4.  **Stop condition:** Do not proceed until `ProjectInstructions.md` is successfully created and validated.

### Phase 2: The Roadmap (Tasks & Docs)
**Source:** `prompts/taskPrompt.txt`
**Goal:** Create the executable task list and documentation structure.

1.  **Read:** `prompts/taskPrompt.txt`, `ProjectInstructions.md`, and `prompts/CursorRulesRequirements.txt`.
2.  **Action:** Generate the `tasks.json` file containing the breakdown of work based on the Project Instructions.
3.  **Action:** Initialize `docs/docs.json` as specified.
4.  **Stop condition:** Verify `tasks.json` exists and contains a logical breakdown of the project.

### Phase 3: Governance (Cursor Rules)
**Source:** `prompts/Cursor-Rules.txt`
**Goal:** Configure the AI agent's behavior and strict project rules.

1.  **Read:** `prompts/Cursor-Rules.txt`, `ProjectInstructions.md`, `prompts/CursorRulesRequirements.txt`, and `tasks.json`.
2.  **Action:** Generate the specific `.mdc` rule files in `.cursor/rules/` (e.g., `tech_stack.mdc`, `workflow.mdc`).
3.  **Stop condition:** Verify that rules are created and cover the requirements from Phase 1 & 2.

### Phase 4: Foundation (UI Scaffolding)
**Source:** `prompts/UI_Prompt.txt`
**Goal:** Implement the initial visual and technical foundation.

1.  **Read:** `prompts/UI_Prompt.txt`, `ProjectInstructions.md`, and the newly created `.cursor/rules/`.
2.  **Action:** Execute the UI prompt to generate the base directory structure, install dependencies, and create initial UI components/themes as defined.
3.  **Stop condition:** Verify the project runs (if applicable) or that the base code structure is in place.

---

### Final Verification
**Once all phases are complete, report:**
1.  ✅ `ProjectInstructions.md` created.
2.  ✅ `tasks.json` & `docs.json` initialized.
3.  ✅ Cursor Rules (`.mdc`) installed.
4.  ✅ UI Foundation scaffolded.

**Command:** "Project Setup Complete. Ready to start Task 1 from tasks.json."
