<?php
function statusBadge(string $s): string {
    $map = ['Active'=>'badge-active','Inactive'=>'badge-inactive','Resigned'=>'badge-resigned','Leave'=>'badge-leave'];
    $cls = $map[$s] ?? 'badge-inactive';
    return "<span class='$cls px-2.5 py-1 rounded-full text-xs font-semibold'>$s</span>";
}
?>

<!-- Filters -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 mb-5">
    <form method="GET" action="<?= $basePath ?>/employees/index" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Status</label>
            <select name="status" class="border border-slate-200 rounded-lg px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-300">
                <option value="">All Status</option>
                <?php foreach (['Active','Inactive','Resigned','Leave'] as $s): ?>
                <option value="<?= $s ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Site</label>
            <select name="site_id" class="border border-slate-200 rounded-lg px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-300">
                <option value="">All Sites</option>
                <?php foreach ($sites as $site): ?>
                <option value="<?= $site['site_id'] ?>" <?= ($filters['site_id'] ?? '') == $site['site_id'] ? 'selected' : '' ?>><?= htmlspecialchars($site['site_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Role</label>
            <select name="role_id" class="border border-slate-200 rounded-lg px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-300">
                <option value="">All Roles</option>
                <?php foreach ($roles as $role): ?>
                <option value="<?= $role['role_id'] ?>" <?= ($filters['role_id'] ?? '') == $role['role_id'] ? 'selected' : '' ?>><?= htmlspecialchars($role['role_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500 mb-1">Shift</label>
            <select name="shift_id" class="border border-slate-200 rounded-lg px-3 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-300">
                <option value="">All Shifts</option>
                <?php foreach ($shifts as $shift): ?>
                <option value="<?= $shift['shift_id'] ?>" <?= ($filters['shift_id'] ?? '') == $shift['shift_id'] ? 'selected' : '' ?>><?= htmlspecialchars($shift['shift_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            Filter
        </button>
        <a href="<?= $basePath ?>/employees/index" class="text-slate-500 hover:text-slate-700 text-sm px-3 py-2">Clear</a>
    </form>
</div>

<!-- Employee Table -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-100">
    <div class="px-5 py-4 border-b border-slate-100">
        <h2 class="text-slate-700 font-semibold">All Employees
            <span class="text-slate-400 font-normal text-sm ml-2">(<?= count($employees) ?> records)</span>
        </h2>
    </div>
    <div class="p-5 overflow-x-auto">
        <table id="employeeTable" class="w-full text-sm" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Site</th>
                    <th>Shift</th>
                    <th>Status</th>
                    <th>Added</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($employees as $emp): ?>
                <tr>
                    <td class="font-mono text-slate-400 text-xs">#<?= str_pad($emp['employee_id'],4,'0',STR_PAD_LEFT) ?></td>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full overflow-hidden flex-shrink-0">
                                <?php if (!empty($emp['photo'])): ?>
                                    <img src="<?= $basePath ?>/assets/uploads/<?= htmlspecialchars($emp['photo']) ?>"
                                         alt="" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full bg-brand-100 flex items-center justify-center text-brand-700 font-bold text-xs">
                                        <?= strtoupper(substr($emp['first_name'],0,1).substr($emp['last_name'],0,1)) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <span class="font-medium text-slate-800">
                                <?= htmlspecialchars($emp['last_name'].', '.$emp['first_name'].($emp['middle_name'] ? ' '.$emp['middle_name'] : '')) ?>
                            </span>
                        </div>
                    </td>
                    <td class="text-slate-600"><?= htmlspecialchars($emp['role_name']) ?></td>
                    <td class="text-slate-600"><?= htmlspecialchars($emp['site_name']) ?></td>
                    <td class="text-slate-600"><?= htmlspecialchars($emp['shift_name']) ?></td>
                    <td><?= statusBadge($emp['status']) ?></td>
                    <td class="text-slate-400 text-xs"><?= date('M d, Y', strtotime($emp['created_at'])) ?></td>
                    <td>
                        <div class="flex items-center gap-1">
                            <a href="<?= $basePath ?>/employees/view/<?= $emp['employee_id'] ?>"
                               title="View"
                               class="w-7 h-7 rounded-md bg-slate-100 hover:bg-brand-100 text-slate-500 hover:text-brand-700 flex items-center justify-center transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                            <a href="<?= $basePath ?>/employees/edit/<?= $emp['employee_id'] ?>"
                               title="Edit"
                               class="w-7 h-7 rounded-md bg-slate-100 hover:bg-amber-100 text-slate-500 hover:text-amber-700 flex items-center justify-center transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            <button onclick="confirmDelete(<?= $emp['employee_id'] ?>, '<?= htmlspecialchars($emp['first_name'].' '.$emp['last_name'], ENT_QUOTES) ?>')"
                               title="Delete"
                               class="w-7 h-7 rounded-md bg-slate-100 hover:bg-red-100 text-slate-500 hover:text-red-600 flex items-center justify-center transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Delete Confirm Modal -->
<div id="deleteModal" class="hidden fixed inset-0 z-50 items-center justify-center">
    <div class="modal-backdrop absolute inset-0"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm mx-4">
        <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <h3 class="text-slate-800 font-semibold text-center text-lg mb-1">Delete Employee</h3>
        <p class="text-slate-500 text-sm text-center mb-5">Are you sure you want to delete <strong id="deleteEmployeeName"></strong>? This action cannot be undone.</p>
        <div class="flex gap-3">
            <button onclick="closeModal('deleteModal')" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium py-2.5 rounded-lg transition-colors">Cancel</button>
            <a id="deleteLink" href="#" class="flex-1 bg-red-500 hover:bg-red-600 text-white text-sm font-medium py-2.5 rounded-lg transition-colors text-center">Delete</a>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#employeeTable').DataTable({
        pageLength: 10,
        order: [[0, 'desc']],
        columnDefs: [{ orderable: false, targets: 7 }],
        language: {
            search: '',
            searchPlaceholder: 'Search employees...',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ employees',
        }
    });
});

function confirmDelete(id, name) {
    document.getElementById('deleteEmployeeName').textContent = name;
    document.getElementById('deleteLink').href = '<?= $basePath ?>/employees/delete/' + id;
    openModal('deleteModal');
}
</script>
