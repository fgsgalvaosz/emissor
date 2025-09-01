<?php $__env->startSection('title', 'Lista de MDFe'); ?>

<?php $__env->startSection('content'); ?>

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        <small>Gerencia MDFe</small>
    </h1>
    <!-- <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Level</a></li>
        <li class="active">Here</li>
    </ol> -->
</section>

<!-- Main content -->
<section class="content">

    <?php $__env->startComponent('components.widget', ['class' => 'box-primary', 'title' => 'Todos os Documentos']); ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('user.create')): ?>
    <?php $__env->slot('tool'); ?>

    <div class="box-tools">
        <a style="margin-left: 4px;" class="btn btn-block btn-primary" 
        href="<?php echo e(route('mdfe.create'), false); ?>" >
        <i class="fa fa-plus"></i> <?php echo app('translator')->get( 'messages.add' ); ?></a>
    </div>
    <div class="box-tools">
        <a class="btn btn-block btn-danger" 
        href="<?php echo e(route('mdfe.nao-encerrados'), false); ?>" >
        <i class="fa fa-list"></i> Documentos não encerrados</a>
    </div>

    <?php $__env->endSlot(); ?>
    <?php endif; ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('user.view')): ?>
    <div class="table-responsive">
        <table class="table table-bordered table-striped" id="users_table">
            <thead>
                <tr>
                    <th>UF Início</th>
                    <th>UF Fim</th>
                    <th>Data início da viagem</th>
                    <th>Condutor</th>
                    <th>Valor da carga</th>
                    <th>Quantidade da carga</th>
                    <th>Veículo de tração</th>
                    <th>Estado</th>
                    <th>Ação</th>
                </tr>
            </thead>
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
    //Roles table
    $(document).ready( function(){
        var users_table = $('#users_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                'url': '/mdfe',
                error: function(err){
                    console.log(err)
                }
            },
            columnDefs: [ {
                "targets": [4],
                "orderable": false,
                "searchable": false
            } ],
            "columns":[
            {"data":"uf_inicio"},
            {"data":"uf_fim"},
            {"data":"data_inicio_viagem"},
            {"data":"condutor_nome"},
            {"data":"valor_carga"},
            {"data":"quantidade_carga"},
            {"data":"veiculo"},
            {"data":"estado"},
            {"data":"action"}
            ]
        });

        
    });
    
    
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/mdfe/index.blade.php ENDPATH**/ ?>