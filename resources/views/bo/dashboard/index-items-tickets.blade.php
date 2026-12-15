<!-- TICKETS -->
<div class="row">
    <div class="col-md-4 col-sm-12">
        <!-- INCIDENT -->
        <div class="info-box">
            <span class="info-box-icon bg-danger"><i class="fa fa-exclamation-triangle"></i></span>

            <div class="info-box-content">
            <span class="info-box-text">incident</span>
            <span class="info-box-number">{{ $viewModel->data->ticket->incident ?? 0 }}</span>
            </div>
            <!-- /.info-box-content -->
        </div> <!-- /.info-box -->        
    </div>
    <div class="col-md-4 col-sm-12">
        <!-- REQUEST -->
        <div class="info-box">
            <span class="info-box-icon bg-success"><i class="fa fa-comments"></i></span>

            <div class="info-box-content">
            <span class="info-box-text">request</span>
            <span class="info-box-number">{{ $viewModel->data->ticket->request ?? 0 }}</span>
            </div>
            <!-- /.info-box-content -->
        </div> <!-- /.info-box -->        
    </div>
    <div class="col-md-4 col-sm-12">
        <!-- PENDING -->
        <div class="info-box">
            <span class="info-box-icon bg-warning"><i class="fa fa-pause"></i></span>

            <div class="info-box-content">
            <span class="info-box-text">pending</span>
            <span class="info-box-number">{{ $viewModel->data->ticket->pending ?? 0 }}</span>
            </div>
            <!-- /.info-box-content -->
        </div> <!-- /.info-box -->        
    </div>
</div>