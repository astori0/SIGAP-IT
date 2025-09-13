{{-- resources/views/pdf/tickets.blade.php --}}
<html>
<head><meta charset="utf-8"><style>table{width:100%;border-collapse:collapse}td,th{border:1px solid #444;padding:6px;font-size:12px}</style></head>
<body>
<h3>Daftar Tiket</h3>
<table>
  <thead><tr>
    <th>Kode</th><th>Tanggal</th><th>Pengadu</th><th>Kategori</th><th>Subjek</th><th>Prioritas</th><th>Status</th>
  </tr></thead>
  <tbody>
  @foreach($tickets as $t)
    <tr>
      <td>{{ $t->code }}</td>
      <td>{{ $t->created_at->format('Y-m-d H:i') }}</td>
      <td>{{ $t->user->name ?? '-' }}</td>
      <td>{{ $t->category->name ?? '-' }}</td>
      <td>{{ $t->subject }}</td>
      <td>{{ ucfirst($t->priority) }}</td>
      <td>{{ str_replace('_',' ', $t->status->value) }}</td>
    </tr>
  @endforeach
  </tbody>
</table>
</body>
</html>
