<?php

declare(strict_types=1);

namespace KadabraCore;

use Composer\Composer;
use Composer\EventDispatcher\EventSubscriberInterface;
use Composer\IO\IOInterface;
use Composer\Plugin\PluginInterface;
use Composer\Script\Event;
use Composer\Script\ScriptEvents;

/**
 * Composer plugin que instala las políticas transversales de kadabra-core.
 *
 * Instala al proyecto destino:
 *   - .claude/policies/core/   (siempre sobreescribe — son políticas de Capa 0)
 *   - .claude/policies/project/ con README y _TEMPLATE (solo si no existe)
 *   - .claude/logs/ con _TEMPLATE.md (solo si no existe)
 */
class CorePlugin implements PluginInterface, EventSubscriberInterface {

  private Composer $composer;
  private IOInterface $io;

  public function activate(Composer $composer, IOInterface $io): void {
    $this->composer = $composer;
    $this->io = $io;
  }

  public function deactivate(Composer $composer, IOInterface $io): void {}

  public function uninstall(Composer $composer, IOInterface $io): void {}

  public static function getSubscribedEvents(): array {
    return [
      ScriptEvents::POST_INSTALL_CMD => ['onPostInstall', 0],
      ScriptEvents::POST_UPDATE_CMD  => ['onPostUpdate', 0],
    ];
  }

  public function onPostInstall(Event $event): void {
    $this->run('install');
  }

  public function onPostUpdate(Event $event): void {
    $this->run('update');
  }

  private function run(string $command): void {
    $vendorDir = $this->composer->getConfig()->get('vendor-dir');
    $coreRoot  = $vendorDir . '/kadabrait_uy/kadabra-core';

    if (!is_dir($coreRoot)) {
      return;
    }

    // Project root = 3 levels up from vendor/kadabrait_uy/kadabra-core
    $projectRoot = realpath($coreRoot . '/../../../');
    if (!$projectRoot || !file_exists($projectRoot . '/composer.json')) {
      return;
    }

    $isUpdate = ($command === 'update');

    $this->io->write('');
    $this->io->write('<info>kadabrait_uy/kadabra-core: installing core policies...</info>');

    // Capa 0: políticas transversales — siempre sobreescribir (son del experto)
    $this->syncPoliciesCore($coreRoot, $projectRoot);

    // README del sistema de políticas — siempre sobreescribir (es infraestructura de Capa 0)
    $this->syncPoliciesReadme($coreRoot, $projectRoot);

    // Directorio de proyecto (Capa 2) — nunca sobreescribir (son del equipo del proyecto)
    $this->initProjectPolicies($coreRoot, $projectRoot);

    // Directorio de logs de sesión — nunca sobreescribir
    $this->initSessionLogs($coreRoot, $projectRoot);

    $this->io->write('<info>kadabrait_uy/kadabra-core: done.</info>');
    $this->io->write('');
  }

  /**
   * Copia/actualiza policies/core/ → .claude/policies/core/ (siempre force).
   * Estas son las políticas de Capa 0 — el proyecto no las edita.
   */
  private function syncPoliciesCore(string $coreRoot, string $projectRoot): void {
    $src  = $coreRoot    . '/policies/core';
    $dest = $projectRoot . '/.claude/policies/core';

    if (!is_dir($src)) {
      return;
    }

    $this->ensureDir($dest);
    $this->forceCopyDir($src, $dest);
    $this->io->write('  ↺ .claude/policies/core/ (Capa 0 — sobreescrito)');
  }

  /**
   * Copia templates/policies-readme.md → .claude/policies/README.md (siempre force).
   * Es infraestructura de Capa 0 — el proyecto no la edita.
   */
  private function syncPoliciesReadme(string $coreRoot, string $projectRoot): void {
    $src  = $coreRoot    . '/templates/policies-readme.md';
    $dest = $projectRoot . '/.claude/policies/README.md';

    if (!file_exists($src)) {
      return;
    }

    $this->ensureDir(dirname($dest));
    copy($src, $dest);
    $this->io->write('  ↺ .claude/policies/README.md (Capa 0 — sobreescrito)');
  }

  /**
   * Inicializa .claude/policies/project/ con README y _TEMPLATE.
   * Solo crea los archivos si no existen — el proyecto los gestiona.
   */
  private function initProjectPolicies(string $coreRoot, string $projectRoot): void {
    $dest = $projectRoot . '/.claude/policies/project';
    $this->ensureDir($dest);

    $this->copyIfMissing(
      $coreRoot . '/templates/project-policies-readme.md',
      $dest . '/README.md'
    );
    $this->copyIfMissing(
      $coreRoot . '/templates/project-policies-template.md',
      $dest . '/_TEMPLATE.md'
    );
  }

  /**
   * Inicializa .claude/logs/ con la plantilla de sesión.
   * Solo crea si no existe.
   */
  private function initSessionLogs(string $coreRoot, string $projectRoot): void {
    $dest = $projectRoot . '/.claude/logs';
    $this->ensureDir($dest);

    $gitkeep = $dest . '/.gitkeep';
    if (!file_exists($gitkeep)) {
      touch($gitkeep);
    }

    $this->copyIfMissing(
      $coreRoot . '/templates/session-log-template.md',
      $dest . '/_TEMPLATE.md'
    );

    $this->io->write('  ✓ .claude/logs/_TEMPLATE.md');
  }

  // =========================================================================
  // File helpers
  // =========================================================================

  private function ensureDir(string $path): void {
    if (!is_dir($path)) {
      mkdir($path, 0755, true);
    }
  }

  private function forceCopyDir(string $src, string $dest): void {
    $items = new \RecursiveIteratorIterator(
      new \RecursiveDirectoryIterator($src, \RecursiveDirectoryIterator::SKIP_DOTS),
      \RecursiveIteratorIterator::SELF_FIRST
    );

    foreach ($items as $item) {
      $relative = substr($item->getPathname(), strlen($src) + 1);
      $target   = $dest . '/' . $relative;

      if ($item->isDir()) {
        $this->ensureDir($target);
      } else {
        copy($item->getPathname(), $target);
      }
    }
  }

  private function copyIfMissing(string $src, string $dest): void {
    if (!file_exists($src)) {
      return;
    }

    if (!file_exists($dest)) {
      copy($src, $dest);
      $this->io->write('  ✓ ' . basename($dest));
    } else {
      $this->io->write('  ⊘ ' . basename($dest) . ' already exists — skipped');
    }
  }

}
