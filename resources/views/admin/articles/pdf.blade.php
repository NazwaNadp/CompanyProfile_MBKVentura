<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body{font-family:sans-serif;font-size:11px;color:#222;}
        h2{color:#003399;border-bottom:2px solid #FFB800;padding-bottom:6px;}
        .subtitle{color:#666;font-size:10px;margin-bottom:16px;}
        table{width:100%;border-collapse:collapse;}
        th{background:#003399;color:#fff;padding:7px 8px;text-align:left;}
        td{padding:6px 8px;border-bottom:1px solid #eee;}
        tr:nth-child(even) td{background:#f5f8ff;}
        .badge-publik{background:#198754;color:#fff;padding:2px 8px;border-radius:12px;font-size:9px;}
        .badge-draft{background:#6c757d;color:#fff;padding:2px 8px;border-radius:12px;font-size:9px;}
        .footer{margin-top:20px;text-align:center;color:#aaa;font-size:9px;}
    </style>
</head>
<body>
    <h2>Laporan Artikel / Berita</h2>
    <p class="subtitle">PT Mitra Bisnis Keluarga Ventura &mdash; Dicetak: {{ now()->format('d F Y, H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th style="width:30px">#</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        @foreach($articles as $i => $a)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $a->title }}</td>
            <td>{{ $a->category ?? '-' }}</td>
            <td>{{ $a->published_at?->format('d M Y') ?? '-' }}</td>
            <td><span class="{{ $a->is_published ? 'badge-publik' : 'badge-draft' }}">{{ $a->is_published ? 'Publik' : 'Draft' }}</span></td>
        </tr>
        @endforeach
        </tbody>
    </table>
    <p class="footer">Total: {{ $articles->count() }} artikel &mdash; www.mbk-ventura.com</p>
</body>
</html>
