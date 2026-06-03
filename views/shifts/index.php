<div class="flex items-center justify-between mb-5">
    <div>
        <h2 class="text-slate-700 font-semibold text-lg">Shift Management</h2>
        <p class="text-slate-400 text-sm">Manage employee work shifts.</p>
    </div>
    <button onclick="openModal('addShiftModal')"
            class="flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Shift
    </button>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100">
    <table id="shiftTable" class="w-full text-sm" style="width:100%">
        <thead>
            <tr>
                <th>#</th>
                <th>Shift Name</th>
                <th>Employees</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($shifts as $i => $shift): ?>
            <tr>
                <td class="text-slate-400 text-xs font-mono"><?= $i+1 ?></td>
                <td>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full <?= $shift['shift_name'] === 'Morning' ? 'bg-amber-400' : ($shift['shift_name'] === 'Mid' ? 'bg-blue-400' : 'bg-indigo-600') ?>"></span>
                        <span class="font-medium text-slate-800"><?= htmlspecialchars($shift['shift_name']) ?></span>
                    </div>
                </td>
                <td>
                    <span class="bg-cyan-50 text-cyan-700 px-2.5 py-1 rounded-full text-xs font-semibold">
                        <?= $shift['employee_count'] ?> employees
                    </span>
                </td>
                <td>
                    <div class="flex gap-1">
                        <button onclick='openEditShift(<?= $shift["shift_id"] ?>, <?= json_encode($shift["shift_name"]) ?>)'
                                class="w-7 h-7 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 flex items-center justify-center transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </button>
                        <button onclick='confirmDeleteShift(<?= $shift["shift_id"] ?>, <?= json_encode($shift["shift_name"]) ?>, <?= $shift["employee_count"] ?>)'
                                class="w-7 h-7 rounded-md bg-red-50 hover:bg-red-100 text-red-500 flex items-center justify-center transition-colors">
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

<!-- Add Shift Modal -->
<div id="addShiftModal" class="hidden fixed inset-0 z-50 items-center justify-center">
    <div class="modal-backdrop absolute inset-0"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm mx-4">
        <h3 class="text-slate-800 font-semibold mb-4">Add New Shift</h3>
        <form method="POST" action="<?= $basePath ?>/shifts/store">
            <input type="text" name="shift_name" required placeholder="e.g. Graveyard"
                   class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-300 mb-4">
            <div class="flex gap-3">
                <button type="button" onclick="closeModal('addShiftModal')" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium py-2.5 rounded-xl">Cancel</button>
                <button type="submit" class="flex-1 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium py-2.5 rounded-xl">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Shift Modal -->
<div id="editShiftModal" class="hidden fixed inset-0 z-50 items-center justify-center">
    <div class="modal-backdrop absolute inset-0"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm mx-4">
        <h3 class="text-slate-800 font-semibold mb-4">Edit Shift</h3>
        <form id="editShiftForm" method="POST" action="">
            <input type="text" id="editShiftName" name="shift_name" required
                   class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-300 mb-4">
            <div class="flex gap-3">
                <button type="button" onclick="closeModal('editShiftModal')" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium py-2.5 rounded-xl">Cancel</button>
                <button type="submit" class="flex-1 bg-brand-600 hover:bg-brand-700 text-white text-sm font-medium py-2.5 rounded-xl">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Shift Modal -->
<div id="deleteShiftModal" class="hidden fixed inset-0 z-50 items-center justify-center">
    <div class="modal-backdrop absolute inset-0"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm mx-4">
        <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <h3 class="text-slate-800 font-semibold text-center text-lg mb-1">Delete Shift</h3>
        <p class="text-slate-500 text-sm text-center mb-5" id="deleteShiftMsg"></p>
        <div class="flex gap-3">
            <button onclick="closeModal('deleteShiftModal')" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium py-2.5 rounded-xl">Cancel</button>
            <a id="deleteShiftLink" href="#" class="flex-1 bg-red-500 hover:bg-red-600 text-white text-sm font-medium py-2.5 rounded-xl text-center">Delete</a>
        </div>
    </div>
</div>

<script>
$(document).ready(() => $('#shiftTable').DataTable({ columnDefs: [{orderable:false, targets:3}] }));

function openEditShift(id, name) {
    document.getElementById('editShiftForm').action = '<?= $basePath ?>/shifts/update/' + id;
    document.getElementById('editShiftName').value = name;
    openModal('editShiftModal');
}
function confirmDeleteShift(id, name, count) {
    if (count > 0) {
        document.getElementById('deleteShiftMsg').textContent = `"${name}" shift has ${count} assigned employee(s) and cannot be deleted.`;
        document.getElementById('deleteShiftLink').classList.add('opacity-50','pointer-events-none');
    } else {
        document.getElementById('deleteShiftMsg').textContent = `Are you sure you want to delete the "${name}" shift?`;
        document.getElementById('deleteShiftLink').classList.remove('opacity-50','pointer-events-none');
        document.getElementById('deleteShiftLink').href = '<?= $basePath ?>/shifts/delete/' + id;
    }
    openModal('deleteShiftModal');
}
</script>
