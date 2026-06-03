<?php
function statusBadge(string $s): string {
    $map = ['Active'=>'badge-active','Inactive'=>'badge-inactive','Resigned'=>'badge-resigned','Leave'=>'badge-leave'];
    $cls = $map[$s] ?? 'badge-inactive';
    return "<span class='$cls px-3 py-1 rounded-full text-xs font-semibold'>$s</span>";
}
$hasPhoto = !empty($employee['photo']);
$photoUrl = $hasPhoto ? $basePath . '/assets/uploads/' . $employee['photo'] : '';
?>

<nav class="flex items-center gap-2 text-sm text-slate-400 mb-5">
    <a href="<?= $basePath ?>/employees/index" class="hover:text-brand-600">Employees</a>
    <span>/</span>
    <span class="text-slate-700"><?= htmlspecialchars($employee['first_name'].' '.$employee['last_name']) ?></span>
</nav>

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100">
        <!-- Profile Header -->
        <div class="px-6 py-6 border-b border-slate-100 flex items-center gap-5">
            <!-- Avatar / Photo -->
            <div class="w-20 h-20 rounded-2xl overflow-hidden flex-shrink-0 shadow-sm">
                <?php if ($hasPhoto): ?>
                    <img src="<?= htmlspecialchars($photoUrl) ?>" alt="<?= htmlspecialchars($employee['first_name']) ?>"
                         class="w-full h-full object-cover">
                <?php else: ?>
                    <div class="w-full h-full bg-brand-100 flex items-center justify-center text-brand-700 font-bold text-2xl">
                        <?= strtoupper(substr($employee['first_name'],0,1).substr($employee['last_name'],0,1)) ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-1">
                    <h2 class="text-slate-800 font-bold text-xl">
                        <?= htmlspecialchars($employee['first_name'].' '.($employee['middle_name'] ? $employee['middle_name'].' ' : '').$employee['last_name']) ?>
                    </h2>
                    <?= statusBadge($employee['status']) ?>
                </div>
                <p class="text-slate-400 text-sm font-mono">#<?= str_pad($employee['employee_id'],4,'0',STR_PAD_LEFT) ?></p>
            </div>
            <a href="<?= $basePath ?>/employees/edit/<?= $employee['employee_id'] ?>"
               class="flex items-center gap-2 bg-amber-50 hover:bg-amber-100 text-amber-700 text-sm font-medium px-4 py-2 rounded-xl transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
        </div>

        <!-- Details Grid -->
        <div class="p-6 grid grid-cols-2 gap-6">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Site</p>
                <p class="text-slate-800 font-medium"><?= htmlspecialchars($employee['site_name']) ?></p>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Role</p>
                <p class="text-slate-800 font-medium"><?= htmlspecialchars($employee['role_name']) ?></p>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Shift</p>
                <p class="text-slate-800 font-medium"><?= htmlspecialchars($employee['shift_name']) ?></p>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Status</p>
                <?= statusBadge($employee['status']) ?>
            </div>
            <div class="col-span-2">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Date Added</p>
                <p class="text-slate-800 font-medium"><?= date('F j, Y \a\t g:i A', strtotime($employee['created_at'])) ?></p>
            </div>
        </div>

        <div class="px-6 py-4 bg-slate-50 rounded-b-2xl">
            <a href="<?= $basePath ?>/employees/index" class="text-slate-500 hover:text-slate-700 text-sm">&larr; Back to list</a>
        </div>
    </div>
</div>
