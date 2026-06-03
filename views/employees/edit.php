<!-- Breadcrumb -->
<nav class="flex items-center gap-2 text-sm text-slate-400 mb-5">
    <a href="<?= $basePath ?>/employees/index" class="hover:text-brand-600">Employees</a>
    <span>/</span>
    <span class="text-slate-700">Edit Employee</span>
</nav>

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100">
        <div class="px-6 py-5 border-b border-slate-100">
            <h2 class="text-slate-800 font-semibold">Edit Employee</h2>
            <p class="text-slate-400 text-sm mt-0.5">
                #<?= str_pad($employee['employee_id'],4,'0',STR_PAD_LEFT) ?> &mdash;
                <?= htmlspecialchars($employee['first_name'].' '.$employee['last_name']) ?>
            </p>
        </div>

        <form method="POST" action="<?= $basePath ?>/employees/update/<?= $employee['employee_id'] ?>"
              enctype="multipart/form-data" class="p-6 space-y-5">

            <!-- Photo Upload -->
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-2">Employee Photo</label>
                <div class="flex items-center gap-5">
                    <?php
                    $hasPhoto = !empty($employee['photo']);
                    $photoUrl = $hasPhoto ? $basePath . '/assets/uploads/' . $employee['photo'] : '';
                    ?>
                    <div id="photoPreviewWrap" class="w-24 h-24 rounded-2xl bg-brand-50 border-2 <?= $hasPhoto ? 'border-brand-300' : 'border-dashed border-brand-200' ?> flex items-center justify-center overflow-hidden flex-shrink-0">
                        <div id="photoPlaceholder" class="flex flex-col items-center gap-1 text-brand-300 <?= $hasPhoto ? 'hidden' : '' ?>">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span class="text-xs">No photo</span>
                        </div>
                        <img id="photoPreview" src="<?= htmlspecialchars($photoUrl) ?>" alt="Preview"
                             class="<?= $hasPhoto ? '' : 'hidden' ?> w-full h-full object-cover">
                    </div>
                    <div class="flex-1">
                        <label for="photoInput" class="cursor-pointer inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-4 py-2 rounded-xl transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            <?= $hasPhoto ? 'Change Photo' : 'Choose Photo' ?>
                        </label>
                        <input type="file" id="photoInput" name="photo" accept="image/*" class="hidden" onchange="previewPhoto(this)">
                        <p class="text-slate-400 text-xs mt-2">JPG, PNG, GIF or WEBP &middot; Max 3MB<?= $hasPhoto ? ' &middot; Upload new to replace current' : ' &middot; Optional' ?></p>
                        <p id="photoFileName" class="text-brand-600 text-xs mt-1 hidden"></p>
                        <?php if ($hasPhoto): ?>
                        <p class="text-slate-400 text-xs mt-1">Current: <span class="text-slate-600"><?= htmlspecialchars($employee['photo']) ?></span></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <hr class="border-slate-100">

            <!-- Name Row -->
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">First Name <span class="text-red-400">*</span></label>
                    <input type="text" name="first_name" required value="<?= htmlspecialchars($employee['first_name']) ?>"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-300">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Middle Name</label>
                    <input type="text" name="middle_name" value="<?= htmlspecialchars($employee['middle_name'] ?? '') ?>"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-300">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Last Name <span class="text-red-400">*</span></label>
                    <input type="text" name="last_name" required value="<?= htmlspecialchars($employee['last_name']) ?>"
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-300">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Site <span class="text-red-400">*</span></label>
                    <select name="site_id" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-300 bg-white">
                        <?php foreach ($sites as $site): ?>
                        <option value="<?= $site['site_id'] ?>" <?= $site['site_id'] == $employee['site_id'] ? 'selected' : '' ?>><?= htmlspecialchars($site['site_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Role <span class="text-red-400">*</span></label>
                    <select name="role_id" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-300 bg-white">
                        <?php foreach ($roles as $role): ?>
                        <option value="<?= $role['role_id'] ?>" <?= $role['role_id'] == $employee['role_id'] ? 'selected' : '' ?>><?= htmlspecialchars($role['role_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Shift <span class="text-red-400">*</span></label>
                    <select name="shift_id" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-300 bg-white">
                        <?php foreach ($shifts as $shift): ?>
                        <option value="<?= $shift['shift_id'] ?>" <?= $shift['shift_id'] == $employee['shift_id'] ? 'selected' : '' ?>><?= htmlspecialchars($shift['shift_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status <span class="text-red-400">*</span></label>
                    <select name="status" required class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-300 bg-white">
                        <?php foreach (['Active','Inactive','Resigned','Leave'] as $s): ?>
                        <option value="<?= $s ?>" <?= $employee['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-brand-600 hover:bg-brand-700 text-white font-medium text-sm px-6 py-2.5 rounded-xl transition-colors">Update Employee</button>
                <a href="<?= $basePath ?>/employees/index" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-sm px-6 py-2.5 rounded-xl transition-colors">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('photoPreview').src = e.target.result;
            document.getElementById('photoPreview').classList.remove('hidden');
            document.getElementById('photoPlaceholder').classList.add('hidden');
            document.getElementById('photoFileName').textContent = '✔ New photo: ' + input.files[0].name;
            document.getElementById('photoFileName').classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
