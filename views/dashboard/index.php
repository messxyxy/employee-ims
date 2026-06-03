<?php
// Status badge helper
function statusBadge(string $s): string {
    $map = [
        'Active'   => 'badge-active',
        'Inactive' => 'badge-inactive',
        'Resigned' => 'badge-resigned',
        'Leave'    => 'badge-leave',
    ];
    $cls = $map[$s] ?? 'badge-inactive';
    return "<span class='$cls px-2.5 py-1 rounded-full text-xs font-semibold'>$s</span>";
}
?>

<!-- Stat Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-brand-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-slate-800"><?= $totalEmployees ?></p>
        <p class="text-slate-400 text-sm mt-1">Total Employees</p>
    </div>

    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-slate-800"><?= $activeEmployees ?></p>
        <p class="text-slate-400 text-sm mt-1">Active Employees</p>
    </div>

    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-slate-800"><?= $leaveCount ?></p>
        <p class="text-slate-400 text-sm mt-1">On Leave</p>
    </div>

    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-slate-800"><?= $resignedCount ?></p>
        <p class="text-slate-400 text-sm mt-1">Resigned</p>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    <!-- Bar Chart: By Site -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <h2 class="text-slate-700 font-semibold mb-4">Employees by Site</h2>
        <div class="h-48">
            <canvas id="siteChart"></canvas>
        </div>
    </div>

    <!-- Pie Chart: By Role -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <h2 class="text-slate-700 font-semibold mb-4">Employees by Role</h2>
        <div class="h-48">
            <canvas id="roleChart"></canvas>
        </div>
    </div>
</div>

<!-- Recent Employees -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-100">
    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
        <h2 class="text-slate-700 font-semibold">Recently Added Employees</h2>
        <a href="<?= $basePath ?>/employees/index" class="text-brand-600 text-sm hover:underline">View all →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50">
                    <th class="text-left px-5 py-3 text-slate-500 font-medium text-xs uppercase tracking-wider">Employee</th>
                    <th class="text-left px-5 py-3 text-slate-500 font-medium text-xs uppercase tracking-wider">Role</th>
                    <th class="text-left px-5 py-3 text-slate-500 font-medium text-xs uppercase tracking-wider">Site</th>
                    <th class="text-left px-5 py-3 text-slate-500 font-medium text-xs uppercase tracking-wider">Shift</th>
                    <th class="text-left px-5 py-3 text-slate-500 font-medium text-xs uppercase tracking-wider">Status</th>
                    <th class="text-left px-5 py-3 text-slate-500 font-medium text-xs uppercase tracking-wider">Added</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
            <?php foreach ($recentEmployees as $emp): ?>
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full overflow-hidden flex-shrink-0">
                                <?php if (!empty($emp['photo'])): ?>
                                    <img src="<?= $basePath ?>/assets/uploads/<?= htmlspecialchars($emp['photo']) ?>" alt="" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full bg-brand-100 flex items-center justify-center text-brand-700 font-bold text-xs">
                                        <?= strtoupper(substr($emp['first_name'],0,1) . substr($emp['last_name'],0,1)) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div>
                                <p class="font-medium text-slate-800">
                                    <?= htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']) ?>
                                </p>
                                <p class="text-slate-400 text-xs">#<?= str_pad($emp['employee_id'], 4, '0', STR_PAD_LEFT) ?></p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-slate-600"><?= htmlspecialchars($emp['role_name']) ?></td>
                    <td class="px-5 py-3 text-slate-600"><?= htmlspecialchars($emp['site_name']) ?></td>
                    <td class="px-5 py-3 text-slate-600"><?= htmlspecialchars($emp['shift_name']) ?></td>
                    <td class="px-5 py-3"><?= statusBadge($emp['status']) ?></td>
                    <td class="px-5 py-3 text-slate-400 text-xs"><?= date('M d, Y', strtotime($emp['created_at'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Site bar chart
const siteLabels = <?= json_encode(array_column($bySite, 'site_name')) ?>;
const siteData   = <?= json_encode(array_column($bySite, 'total')) ?>;
new Chart(document.getElementById('siteChart'), {
    type: 'bar',
    data: {
        labels: siteLabels,
        datasets: [{
            label: 'Employees',
            data: siteData,
            backgroundColor: 'rgba(98,112,247,0.8)',
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } },
            x: { grid: { display: false } }
        }
    }
});

// Role pie chart
const roleLabels = <?= json_encode(array_column($byRole, 'role_name')) ?>;
const roleData   = <?= json_encode(array_column($byRole, 'total')) ?>;
const roleColors = ['#6270f7','#22d3ee','#a78bfa','#34d399','#f59e0b','#fb7185','#60a5fa'];
new Chart(document.getElementById('roleChart'), {
    type: 'doughnut',
    data: {
        labels: roleLabels,
        datasets: [{
            data: roleData,
            backgroundColor: roleColors.slice(0, roleLabels.length),
            borderWidth: 0,
            hoverOffset: 6,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: {
            legend: { position: 'right', labels: { boxWidth: 12, padding: 12, font: { size: 11 } } }
        },
        cutout: '65%',
    }
});
</script>
