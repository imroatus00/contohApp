<a href="{{ route('buku.create') }}"> TAMBAH BUKU</a>
<table border=1>
    <tr>
        <th>judul</th>
        <th>deskripsi</th>
        <th>edit / delete</th>
    </tr>
@forelse ($buku as $bukus)
    <tr>
        <td>{{ $bukus->judul }}</td>
        <td>{{ $bukus->deskripsi }}</td>
        <td><a href="{{ route('buku.edit', $bukus->id) }}">edit</a>
        <form action="{{ route('buku.destroy', $bukus->id) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Yakin ingin menghapus')">hapus</button>
        </form>
        </td>
    </tr>
@empty
<div>
    Data Buku belum Tersedia.
</div>
@endforelse
</table>
{{ $buku->links() }}