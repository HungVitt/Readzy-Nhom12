<?php if($status === 'pending'): ?>
    <span class="badge bg-amber-50 text-amber-700 ring-amber-200">● Chờ phê duyệt</span>
<?php elseif($status === 'approved'): ?>
    <span class="badge bg-emerald-50 text-emerald-700 ring-emerald-200">● Đã phê duyệt</span>
<?php else: ?>
    <span class="badge bg-red-50 text-red-700 ring-red-200">● Từ chối</span>
<?php endif; ?>
<?php /**PATH C:\Users\user\Downloads\Nhóm_12_QLDA_code late\readzy\resources\views/partials/status-badge.blade.php ENDPATH**/ ?>