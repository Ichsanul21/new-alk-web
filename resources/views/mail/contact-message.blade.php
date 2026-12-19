<div>
    <h1>Pesan kontak baru</h1>

    <p><strong>Nama:</strong> {{ $contactMessage->name }}</p>
    <p><strong>Email:</strong> {{ $contactMessage->email }}</p>
    @if ($contactMessage->phone)
        <p><strong>WhatsApp:</strong> {{ $contactMessage->phone }}</p>
    @endif
    <p><strong>Waktu:</strong> {{ $contactMessage->created_at->format('d M Y H:i') }}</p>

    <hr>

    <p style="white-space: pre-line;">{{ $contactMessage->message }}</p>
</div>
