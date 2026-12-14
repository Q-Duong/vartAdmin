{{-- Trạng thái chứng nhận CME bản mềm (chỉ người trực tuyến + E-CME được cấp số) --}}
<td>
    @if ($register->certificate_sent_at)
        <span style="color: #27c24c;" title="Số {{ $register->certificate_no }}">
            ✔ Đã gửi<br><small>{{ \Carbon\Carbon::parse($register->certificate_sent_at)->format('H:i d/m/Y') }}</small>
        </span>
    @elseif ($register->certificate_no)
        <span style="color: #FCB322;" title="Số {{ $register->certificate_no }}">Chưa gửi</span>
    @else
        <span style="color: #999;">–</span>
    @endif
</td>
