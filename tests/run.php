<?php

declare(strict_types=1);

foreach (['check_encoding.php', 'validate_structure.php', 'module.php', 'visualization-version.php', 'visu-toolkit.php', 'multisystem.php', 'connection.php', 'connection-status.php', 'workspace.php', 'workspace-connections.php', 'workspace-catalog.php', 'workspace-diagnostics.php', 'workspace-installation.php', 'workspace-ui.php', 'migration.php', 'workspace-setup.php', 'workspace-draft-sync.php', 'draft-merge.php', 'workspace-transfer.php', 'workspace-runtime.php', 'designer.php', 'mqtt.php', 'mqtt5.php', 'health-feedback.php', 'status-refresh.php', 'restart-status.php', 'extension-build.php', 'gateway-topics.php', 'form-size.php', 'runtime-debug-contract.php', 'execution-contract.php', 'editor-work.php', 'editor-calendar.php', 'editor-retrigger.php', 'editor-commands.php', 'module-extension.php'] as $test) {
    $process = proc_open([PHP_BINARY, __DIR__ . '/' . $test], [STDIN, STDOUT, STDERR], $pipes, dirname(__DIR__));
    if (!is_resource($process) || proc_close($process) !== 0) {
        exit(1);
    }
}

foreach ([['node', __DIR__ . '/build-locales.mjs', '--check'], ['node', '--check', __DIR__ . '/../Z2MAutomations/visualization/embedding.js'], ['node', '--check', __DIR__ . '/../Z2MAutomations/visualization/tile.js'], ['node', '--check', __DIR__ . '/../Z2MAutomations/visualization/access.js'], ['node', '--check', __DIR__ . '/native-console-probe.browser.mjs'], ['node', '--check', __DIR__ . '/../Z2MAutomations/visualization/startup.js'], ['node', '--check', __DIR__ . '/../Z2MAutomations/visualization/workspace.js'], ['node', '--check', __DIR__ . '/../Z2MAutomations/visualization/transfer.js'], ['node', '--check', __DIR__ . '/../Z2MAutomations/visualization/runtime.js'], ['node', '--check', __DIR__ . '/../Z2MAutomations/visualization/reader.js'], ['node', '--check', __DIR__ . '/../Z2MAutomations/visualization/creator.js'], ['node', '--check', __DIR__ . '/../Z2MAutomations/visualization/editor.js'], ['node', '--check', __DIR__ . '/../Z2MAutomations/visualization/designer.js'], ['node', __DIR__ . '/build-extension.mjs', '--check'], ['node', '--check', __DIR__ . '/../Z2MAutomations/visualization/layout.js'], ['node', '--import', './tests/locale-setup.mjs', '--test', __DIR__ . '/browser-ci.test.mjs', __DIR__ . '/designer-package.test.mjs', __DIR__ . '/designer-localization.test.mjs', __DIR__ . '/designer-layout.test.mjs', __DIR__ . '/guided-transfer.test.mjs', __DIR__ . '/guided-workspace.test.mjs', __DIR__ . '/designer-embedding.test.mjs', __DIR__ . '/native-console-probe.test.mjs', __DIR__ . '/designer-identity.test.mjs', __DIR__ . '/designer-startup.test.mjs', __DIR__ . '/designer-creation.test.mjs', __DIR__ . '/designer-editing.test.mjs', __DIR__ . '/designer-action-order.test.mjs', __DIR__ . '/designer-management.test.mjs', __DIR__ . '/workspace-designer.test.mjs', __DIR__ . '/workspace-catalog.test.mjs', __DIR__ . '/workspace-diagnostics.test.mjs', __DIR__ . '/workspace-installation.test.mjs', __DIR__ . '/workspace-permissions.test.mjs', __DIR__ . '/workspace-import.test.mjs', __DIR__ . '/workspace-transfer.test.mjs', __DIR__ . '/workspace-runtime.test.mjs', __DIR__ . '/extension.test.mjs', __DIR__ . '/extension-build.test.mjs', __DIR__ . '/runtime.test.mjs', __DIR__ . '/mesh.test.mjs', __DIR__ . '/mesh-three.test.mjs', __DIR__ . '/mesh-eight.test.mjs', __DIR__ . '/mesh-conditions.test.mjs', __DIR__ . '/debug.test.mjs', __DIR__ . '/solar.test.mjs']] as $command) {
    $process = proc_open($command, [STDIN, STDOUT, STDERR], $pipes, dirname(__DIR__));
    if (!is_resource($process) || proc_close($process) !== 0) {
        exit(1);
    }
}

echo "All offline checks passed.\n";
