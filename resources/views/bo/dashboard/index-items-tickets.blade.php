<!-- TICKETS -->
<!-- small box -->
<div class="small-box bg-primary h-100">
    <div class="inner">
        <h3>Open Ticket</h3>

        <p>
            <div class="row">
                <div class="col-md-2">
                    Incident
                </div>
                <div class="col-md-10">
                    : {{ $viewModel->data->ticket->incident }}
                </div>
            </div>
        </p>

        <p>
            <div class="row">
                <div class="col-md-2">
                    Request
                </div>
                <div class="col-md-10">
                    : {{ $viewModel->data->ticket->request }}
                </div>
            </div>
        </p>

        <p>
            <div class="row">
                <div class="col-md-2">
                    Pending
                </div>
                <div class="col-md-10">
                    : {{ $viewModel->data->ticket->pending }}
                </div>
            </div>
        </p>
    </div>
    <div class="icon">
        <i class="fa fa-ticket"></i>
    </div>
</div>
