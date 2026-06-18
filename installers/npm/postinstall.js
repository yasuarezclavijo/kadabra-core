#!/usr/bin/env node
'use strict';

const fs = require('fs');
const path = require('path');

const PACKAGE_ROOT = path.resolve(__dirname, '..', '..');
const PROJECT_ROOT = process.env.INIT_CWD || process.cwd();

// Don't run when installing kadabra-core's own devDependencies
if (PROJECT_ROOT === PACKAGE_ROOT) process.exit(0);

function ensureDir(p) {
  fs.mkdirSync(p, { recursive: true });
}

function forceCopyDir(src, dest) {
  if (!fs.existsSync(src)) return;
  ensureDir(dest);
  for (const entry of fs.readdirSync(src, { withFileTypes: true })) {
    const s = path.join(src, entry.name);
    const d = path.join(dest, entry.name);
    entry.isDirectory() ? forceCopyDir(s, d) : fs.copyFileSync(s, d);
  }
}

function copyIfMissing(src, dest) {
  if (!fs.existsSync(src)) return;
  if (fs.existsSync(dest)) {
    console.log(`  ⊖ ${path.basename(dest)} already exists — skipped`);
    return;
  }
  ensureDir(path.dirname(dest));
  fs.copyFileSync(src, dest);
  console.log(`  ✓ ${path.basename(dest)}`);
}

const T = path.join(PACKAGE_ROOT, 'templates');
const C = path.join(PROJECT_ROOT, '.claude');

console.log('\nkadabrait/kadabra-core: installing core policies...');

// 1. Core policies — always force
forceCopyDir(path.join(PACKAGE_ROOT, 'policies', 'core'), path.join(C, 'policies', 'core'));
console.log('  ↺ .claude/policies/core/ (Capa 0 — sobreescrito)');

// 1b. Policies README — always force (infraestructura Capa 0)
ensureDir(path.join(C, 'policies'));
fs.copyFileSync(path.join(T, 'policies-readme.md'), path.join(C, 'policies', 'README.md'));
console.log('  ↺ .claude/policies/README.md (Capa 0 — sobreescrito)');

// 2. Project policies scaffold — skip if exist
ensureDir(path.join(C, 'policies', 'project'));
copyIfMissing(path.join(T, 'project-policies-readme.md'),   path.join(C, 'policies', 'project', 'README.md'));
copyIfMissing(path.join(T, 'project-policies-template.md'), path.join(C, 'policies', 'project', '_TEMPLATE.md'));

// 3. Logs scaffold — skip if exist
ensureDir(path.join(C, 'logs'));
const gitkeep = path.join(C, 'logs', '.gitkeep');
if (!fs.existsSync(gitkeep)) fs.writeFileSync(gitkeep, '');
copyIfMissing(path.join(T, 'session-log-template.md'), path.join(C, 'logs', '_TEMPLATE.md'));

console.log('kadabrait/kadabra-core: done.\n');
