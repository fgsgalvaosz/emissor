<?php $__env->startSection('title', 'Documentos não encerrados MDFe'); ?>

<?php $__env->startSection('content'); ?>

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>Documentos não encerrados MDFe
        <small>Lista</small>
    </h1>
    <!-- <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Level</a></li>
        <li class="active">Here</li>
    </ol> -->
</section>

<!-- Main content -->
<section class="content">

    <?php $__env->startComponent('components.widget', ['class' => 'box-primary', 'title' => 'MDFe Lista']); ?>

    <?php if(isset($msg) && sizeof($msg) > 0): ?>
    <?php $__currentLoopData = $msg; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <h5 style="color: red"><?php echo e($m, false); ?></h5>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('user.view')): ?>

    <p><?php echo e($message, false); ?></p>

    <div class="table-responsive">
        <table class="table table-bordered table-striped" id="users_table">
            <thead>
                <tr>
                    <th>Local</th>
                    <th>Chave</th>
                    <th>Protocolo</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $naoEncerrados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($n['location_id'], false); ?></td>
                    <td><?php echo e($n['chave'], false); ?></td>
                    <td><?php echo e($n['protocolo'], false); ?></td>
                    <td>
                        <a title="Encererrar" onclick='swal("Atenção!", "Deseja encerrar este documento?", "warning").then((sim) => {if(sim){ location.href="/mdfe/encerrar/<?php echo e($n['chave'], false); ?>/<?php echo e($n['protocolo'], false); ?>/<?php echo e($n['location_id'], false); ?>" }else{return false} })' href="#!">
                            <i class="fa fa-times text-danger"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>


    </div>

   






    <?php endif; ?>
    <?php if (isset($__componentOriginalb3782d3ccf49a4b25eee4a800b6cc4ec3dc93449)): ?>
<?php $component = $__componentOriginalb3782d3ccf49a4b25eee4a800b6cc4ec3dc93449; ?>
<?php unset($__componentOriginalb3782d3ccf49a4b25eee4a800b6cc4ec3dc93449); ?>
<?php endif; ?>
<?php echo $__env->renderComponent(); ?>

    <div class="modal fade user_modal" tabindex="-1" role="dialog" 
    aria-labelledby="gridSystemModalLabel">
</div>

</section>
<!-- /.content -->
<?php $__env->stopSection(); ?>
<?php $__env->startSection('javascript'); ?>
<script type="text/javascript">


</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/mdfe/nao_encerrados.blade.php ENDPATH**/ ?>