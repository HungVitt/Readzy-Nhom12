@if($status === 'pending')
    <span class="badge bg-amber-50 text-amber-700 ring-amber-200">● Chờ phê duyệt</span>
@elseif($status === 'approved')
    <span class="badge bg-emerald-50 text-emerald-700 ring-emerald-200">● Đã phê duyệt</span>
@else
    <span class="badge bg-red-50 text-red-700 ring-red-200">● Từ chối</span>
@endif
