<?php
$st = $status ?? 'PENDING_REVIEW';

$map = [
    'PENDING_REVIEW' => ['label' => 'قيد المراجعة الفنية', 'class' => 'bg-amber-100 text-amber-800 border-amber-200'],
    'APPROVED' => ['label' => 'تمت الموافقة / جاهز للطباعة', 'class' => 'bg-blue-100 text-blue-800 border-blue-200'],
    'PRINTING' => ['label' => 'جاري الطباعة الآن', 'class' => 'bg-indigo-100 text-indigo-800 border-indigo-200'],
    'COMPLETED' => ['label' => 'اكتملت الطباعة', 'class' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
    'READY_FOR_DELIVERY' => ['label' => 'جاهز للاستلام / الشحن', 'class' => 'bg-teal-100 text-teal-800 border-teal-200'],
    'DELIVERED' => ['label' => 'تم التسليم بنجاح', 'class' => 'bg-green-100 text-green-800 border-green-200'],
    'REQUIRES_MODIFICATION' => ['label' => 'يتطلب تعديل / توضيح', 'class' => 'bg-orange-100 text-orange-800 border-orange-200'],
    'REJECTED' => ['label' => 'مرفوض', 'class' => 'bg-rose-100 text-rose-800 border-rose-200'],
    'CANCELLED' => ['label' => 'ملغي', 'class' => 'bg-slate-100 text-slate-700 border-slate-200'],
];

$info = $map[$st] ?? ['label' => $st, 'class' => 'bg-slate-100 text-slate-700 border-slate-200'];
?>
<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border <?= $info['class'] ?>">
    <span class="w-1.5 h-1.5 rounded-full bg-current mr-1.5 ml-1.5"></span>
    <?= $info['label'] ?>
</span>
