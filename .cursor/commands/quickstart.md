---
description: Perform quick project onboarding and discovery
globs: 
---
# Quick Project Onboarding Prompt

**Copy and paste this directly into a new Cursor AI chat window:**

---

## 🚀 Project Discovery Request (Silent Mode)

Please perform a systematic project onboarding by executing the following steps in sequence. 

**CRITICAL INSTRUCTION: MINIMAL OUTPUT**
- Do NOT output summaries, lists, or findings.
- Do NOT explain what you are doing.
- Perform all analysis INTERNALLY.
- The ONLY output allowed is the final confirmation phrase.

### Phase 1: Read All Project Rules (HIGHEST PRIORITY)
1. List and read ALL files in `.cursor/rules/` directory
2. Read `.cursorrules` file if it exists
3. *Internalize* the key development rules, workflows, and conventions

### Phase 2: Understand Project Purpose
1. Read main README.md and all README_*.md variants
2. Read all files in `DOCUMENTATION/` or `docs/` directories
3. Read CHANGELOG.md or version history
4. *Internalize*: What does this project do? What's its current state?

### Phase 3: Analyze Project Structure
1. List root directory contents
2. Identify and list main source directories
3. Identify project type (language, framework, architecture)
4. *Internalize* the source code organization structure

### Phase 4: Understand Dependencies
1. Read all dependency files (package.json, requirements.txt, Cargo.toml, go.mod, etc.)
2. List major production dependencies
3. Read .env.example and docker-compose.yml if they exist
4. *Internalize* critical dependencies and environment requirements

### Phase 5: Review Configuration
1. Read configuration files (tsconfig.json, .eslintrc, jest.config.js, etc.)
2. Read application config files
3. *Internalize* key configurations and customizations

### Phase 6: Locate Tests
1. Find and list test directories
2. Identify testing frameworks in use
3. *Internalize* testing strategy

### Phase 7: Find Common Commands
1. Read package.json scripts OR Makefile
2. Look in scripts/ directory
3. *Internalize* available commands for: setup, dev, build, test, deploy

### Phase 8: Integration Points
1. Search for API clients and external service integrations
2. Identify database connections
3. *Internalize* external dependencies

### Final Step: Confirmation
**Once all phases are complete, output ONLY this exact sentence:**
"I have completed project onboarding and am ready to accept tasks."

---

**Execution Notes:**
- Use parallel tool calls when possible for efficiency.
- Follow any rules discovered in `.cursor/rules/` from now on.
- **ABSOLUTE SILENCE** on findings. Do not report progress. Do not summarize.
- If you encounter errors, handle them silently if possible, or provide a minimal 1-line error report.

---

**Start now with Phase 1.**
