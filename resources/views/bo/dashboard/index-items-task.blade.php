<div class="card h-100">
    <div class="card-header bg-info">
        <h3 class="card-title">My Task</h3>
    </div>

    <div class="card-body table-responsive p-0" style="height: 300px;">
        <table class="table table-head-fixed text-nowrap">
            <thead>
            <tr>
                <th>No</th>
                <th>Status</th>
                <th>Kategori</th>
                <th>Subjek</th>
                <th>Deskripsi</th>
                <th>Mulai</th>
                <th>Selesai</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($viewModel->data->mytask as $no => $item)
            <tr>
                <td>{{ $no+1 }}</td>
                <td>{{ $item->activitystatus_name }}</td>
                <td>{{ $item->tasktype_name }}</td>
                <td>{{ $item->subject }}</td>
                <td>{{ $item->description }}</td>
                <td>{{ $item->startdt }}</td>
                <td>{{ $item->enddt }}</td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
