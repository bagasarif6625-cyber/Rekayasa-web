<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Project</title>
    <style>
        @page { margin: 35px 30px; }
        body { color: #333; font-family: sans-serif; font-size: 11px; }
        h2 { margin: 15px 0 4px; text-align: center; }
        .print-date { color: #777; margin-bottom: 18px; text-align: center; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #aaa; padding: 6px; text-align: left; }
        th { background: #f1f1f1; text-align: center; }
        td.number, td.photo, td.status { text-align: center; }
        img { height: 55px; width: 60px; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA PROJECT</h2>
    <div class="print-date">Tanggal Cetak: {{ now()->format('d-m-Y') }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Judul Project</th>
                <th>Deskripsi</th>
                <th>Teknologi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($projects as $project)
                @php
                    $imageName = str_ends_with(strtolower($project->image ?? ''), '.jgp')
                        ? substr($project->image, 0, -4) . '.jpg'
                        : $project->image;
                    $imagePath = $imageName && !str_contains($imageName, '/')
                        ? public_path('images/' . $imageName)
                        : ($imageName ? storage_path('app/public/' . $imageName) : null);
                @endphp
                <tr>
                    <td class="number">{{ $loop->iteration }}</td>
                    <td class="photo">
                        @if ($imagePath && is_file($imagePath))
                            <img src="{{ $imagePath }}" alt="">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $project->title }}</td>
                    <td>{{ $project->description }}</td>
                    <td>{{ $project->teknologi }}</td>
                    <td class="status">{{ $project->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
