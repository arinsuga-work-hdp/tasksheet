<table id="filter" style="width: 100%;" class="table table-hover-pointer table-head-fixed">
    <thead>
        <tr>
            <th style="width: 3%;"></th>
            <th style="width: 3%;">Status</th>
            <th style="width: 5%;">R.Meeting</th>
            <th style="width: 3%;">Tanggal</th>
            <th style="width: 3%;">Mulai</th>
            <th style="width: 3%;">Selesai</th>
            <th style="width: 15%;">Nama Pemesan</th>
            <th style="width: 60%;">Subject</th>
        </tr>
    </thead>
    <tbody>

        @if (count($viewModel->data->dataRoomorderDashboard->dataTomorrow) == 0)
            <tr>
                <td colspan="9" class="text-center">Data Tidak</td>
            </tr>
        @endif

        @foreach ($viewModel->data->dataRoomorderDashboard->dataTomorrow as $item)
            <tr>
                <td></td>
                <td>
                    @if ($item->orderstatus_id == "4")

                        <div class="badge bg-orange">{{ $item->orderstatus->name }}</div>

                    @elseif ($item->orderstatus_id == "5")

                        <div class="badge bg-success">Done</div>
                    
                    @else
                        {{ $item->orderstatus->name }}
                    @endif
                </td>
                <td>
                    <div class="truncate-multiline">{{ $item->room->code }}</div>
                </td>

                <td>
                    <div class="text-center">{{ $item->fmtMeetingdt }}</div>
                    <div class="text-center bg-danger" style="margin-top: 5px; border-radius: 5px;">{{ $item->day_name }}</div>
                </td>
                <td>
                    <div class="text-center">{{ $item->fmtStartdt }}</div>
                </td>
                <td>
                    <div class="text-center">{{ $item->fmtEnddt }}</div>
                </td>
                <td>
                    <div>{{ $item->name }}</div>
                </td>
                <td>
                    <div class="truncate-multiline">{!! nl2br(e($item->subject)) !!}</div>
                </td>
            </tr>
        @endforeach

    </tbody>
</table>
