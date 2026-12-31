<?php
ksort($obj->acc);
$hasAny = false;
foreach ($obj->acc as $host => $acc) {
    if (count($acc["accounts"]) > 0) { $hasAny = true; break; }
}
if (!$hasAny) {
    echo '<div class="alert alert-warning"><span>No premium accounts configured.</span></div>';
    return;
}
?>
<div class="space-y-4" id="checkall-container">
<?php
ksort($obj->acc);
foreach ($obj->acc as $host => $acc):
    if (count($acc["accounts"]) === 0) continue;
    $hostId = preg_replace('/[^a-zA-Z0-9_-]/', '_', $host);
?>
<div class="card bg-base-100 shadow" id="card-<?php echo $hostId; ?>">
    <div class="card-body p-0">
        <!-- Header -->
        <div class="flex items-center justify-between px-4 py-3 border-b border-base-200">
            <div class="flex items-center gap-2">
                <span class="font-bold text-sm"><?php echo htmlspecialchars($host); ?></span>
                <span class="badge badge-ghost badge-sm"><?php echo count($acc['accounts']); ?> acc</span>
                <span class="loading loading-spinner loading-xs text-primary hidden" id="spinner-<?php echo $hostId; ?>"></span>
            </div>
            <div class="flex gap-2">
                <button class="btn btn-xs btn-primary btn-outline"
                    onclick="checkHostAll('<?php echo addslashes($host); ?>', '<?php echo $hostId; ?>')">
                    Check All
                </button>
            </div>
        </div>

        <!-- Account rows -->
        <div class="overflow-x-auto"><table class="table table-sm">
            <thead>
                <tr class="text-xs text-base-content/50">
                    <th>Account</th>
                    <th class="w-20">Type</th>
                    <th class="w-24">Status</th>
                    <th>Note</th>
                    <th class="w-16"></th>
                </tr>
            </thead>
            <tbody id="tbody-<?php echo $hostId; ?>">
            <?php foreach ($acc['accounts'] as $idx => $account):
                $type    = stristr($account, ':') ? 'account' : 'cookie';
                $display = $obj->isAdmin() ? $account : (substr($account, 0, 5) . '****');
            ?>
            <tr id="row-<?php echo $hostId; ?>-<?php echo $idx; ?>">
                <td class="font-mono text-xs break-all max-w-xs"><?php echo htmlspecialchars($display); ?></td>
                <td><span class="badge badge-ghost badge-xs"><?php echo $type; ?></span></td>
                <td id="status-<?php echo $hostId; ?>-<?php echo $idx; ?>">
                    <span class="badge badge-ghost badge-sm"><?php echo $obj->lang['unknown']; ?></span>
                </td>
                <td id="note-<?php echo $hostId; ?>-<?php echo $idx; ?>" class="text-xs text-base-content/40">—</td>
                <td>
                    <button class="btn btn-xs btn-ghost"
                        onclick="checkHostOne('<?php echo addslashes($host); ?>', '<?php echo $hostId; ?>', <?php echo $idx; ?>)">
                        Check
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>
<?php endforeach; ?>
</div>

<!-- Check All Hosts button -->
<div class="flex justify-end mt-4">
    <button class="btn btn-primary btn-sm" onclick="checkAllHosts()">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Check All Hosts
    </button>
</div>
