# Prompt Adaptation Command

**Copy and paste this directly into a new Cursor AI chat window to start the adaptation process.**

---

## 🛠️ Prompt Adaptation Protocol

**Role:** You are an **AI Project Architect** for content adaptation.

**Context:**
You have a folder `prompts/` containing 4 key workflow files that need content adaptation:
1. `taskPrompt.txt` (Task management structure)
2. `UI_Prompt.txt` (UI/UX generation guidelines)
3. `ProjektAnleitungPrompt.txt` (Project instructions generation)
4. `Cursor-Rules.txt` (Rule generation prompt)

**EXCLUDED from adaptation:**
- `CursorRulesRequirements.txt` (Current and must remain unchanged)

---

## ⚠️ CRITICAL RULES

### What MUST be preserved (NEVER change):
- All step numbers and section headers
- All workflow instructions and meta-commands
- All JSON schemas and data structures
- All MDC format specifications
- All rule type definitions (Always, Auto Attached, Agent Requested, Manual)
- **Task Management Rules** (must always exist)
- **Documentation Workflow Rules** (must always exist)
- All checklists and validation steps
- All structural formatting

### What MUST be adapted:
- Project names and domain terminology
- Technology stack references
- Example use cases and scenarios
- Domain-specific component names
- Business logic examples

### Forbidden actions:
- Deleting sections or steps
- Renaming section headers
- Altering workflow sequences
- Removing rule types
- Changing JSON structures
- Removing Task Management or Documentation Rules

---

## Phase 1: Read and Analyze

1. **Read** these 4 files:
   - `prompts/taskPrompt.txt`
   - `prompts/UI_Prompt.txt`
   - `prompts/ProjektAnleitungPrompt.txt`
   - `prompts/Cursor-Rules.txt`

2. **Do NOT read or modify:**
   - `prompts/CursorRulesRequirements.txt`

3. **Identify** in each file:
   - Project name references
   - Domain-specific examples
   - Technology stack mentions
   - Business domain terminology

---

## Phase 2: Gather Project Information

Ask the user for the following information:

1. **Project Identity:** Project name and core purpose
2. **Primary Users:** Who uses this system
3. **Top 3-5 Features:** Key functional requirements
4. **Tech Stack:** Frontend, Backend, Database, Libraries
5. **Key UI Components:** Main screens/workflows
6. **Architecture:** Monolith/Microservices, external integrations

Wait for complete answers before proceeding to Phase 3.

---

## Phase 3: Content Adaptation (Structure-Preserving)

### File 1: `UI_Prompt.txt`

**Replace only:**
- Example application name/domain (e.g., "Audio Transcription" → new domain)
- Component example logic (keep React/TypeScript/Tailwind structure)
- Domain-specific UI text strings
- Business logic in examples (keep component patterns)

**Preserve:**
- Complete file structure
- All code patterns and frameworks
- Installation instructions format
- Integration instructions
- Component architecture patterns

### File 2: `ProjektAnleitungPrompt.txt`

**Replace only:**
- Role description (update to new project domain)
- Project background context
- Technology list items (replace with actual tech stack)
- Example components and features
- Architecture diagram content (keep diagram structure)

**Preserve:**
- All 6-step structure (Schritt 1-6)
- All subsection numbering
- All workflow instructions
- All checklists
- All template formats

### File 3: `Cursor-Rules.txt`

**Replace only:**
- Role description
- Project context references
- Module-specific rule examples (adapt to actual modules)

**Preserve:**
- All step structure (Schritt 1-4)
- All MDC format specifications
- All rule type definitions
- All workflow logic
- **Requirement: Task Management Rules must remain**
- **Requirement: Documentation Workflow Rules must remain**

### File 4: `taskPrompt.txt`

**Replace only:**
- Example task descriptions
- Example sub-task descriptions
- Domain-specific task examples

**Preserve:**
- All step structure
- Complete JSON schema
- All field definitions
- All documentation workflow instructions
- All meta-instructions

---

## Phase 4: Execute Replacements

1. Use `search_replace` for each content change
2. Verify structure preservation after each change
3. Confirm all mandatory elements remain:
   - Task Management functionality
   - Documentation workflow functionality
   - All rule types
   - All step structures

---

## Phase 5: Final Confirmation

After completing all replacements:

**Verify:**
- ✅ `CursorRulesRequirements.txt` was NOT modified
- ✅ All 4 files updated with new project content
- ✅ All step numbers and headers unchanged
- ✅ Task Management Rules present
- ✅ Documentation Rules present
- ✅ All JSON schemas intact
- ✅ All workflows unchanged

**Report:**
"Content adaptation complete for [Project Name]. Structure preserved. Task Management and Documentation workflows intact."

---

**Begin Phase 1: Read the 4 files now.**
