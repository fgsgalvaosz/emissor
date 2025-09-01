<?php $__env->startSection('content'); ?>

<table class="table" style="border-bottom: 1px solid rgb(206, 206, 206); margin-bottom:10px;  width: 100%;">
	<thead>
		<tr>
			<th class="text-left">Data</th>
			<th class="text-left">Número</th>
			<th class="text-left">Chave</th>
			<th class="text-left">Recibo</th>
			<th class="text-left">Estado</th>
			<th class="text-left">Valor</th>
		</tr>
	</thead>
	<tbody>
		<?php $__currentLoopData = $notasAprovadas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
		<tr>
			<td><?php echo e(\Carbon\Carbon::parse($n->created_at)->format('d/m/Y H:i:s'), false); ?></td>
			<td><?php echo e($n->numero_nfe, false); ?></td>
			<td><?php echo e($n->chave, false); ?></td>
			<td><?php echo e($n->recibo, false); ?></td>
			<td><?php echo e($n->estado, false); ?></td>
			<td><?php echo e(number_format($n->final_total, 2, ',', '.'), false); ?></td>

		</tr>
		<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
	</tbody>
</table>
<h4>Soma total: <strong>R$ <?php echo e(number_format($notasAprovadas->sum('final_total'), 2, ',', '.'), false); ?></strong></h4>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.relatorio_default', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/nfe/print.blade.php ENDPATH**/ ?>