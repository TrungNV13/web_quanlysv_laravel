<div style="position: absolute; top: 25px; right: 30px;">
    <a href="{{ route('dashboard') }}" style="
        padding: 8px 16px;
        background: #3490dc;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 500;
        transition: background 0.3s, transform 0.2s;
    " onmouseover="this.style.background='#2176bd';" onmouseout="this.style.background='#3490dc';">
        ⬅ Quay lại
    </a>    
</div>

<h1 style="margin-top: 80px; text-align:center; color:#343a40;">Danh sách tất cả người dùng</h1>

<table style="width:100%; border-collapse: collapse; margin-top:20px; font-family: Arial, sans-serif;">
    <thead>
        <tr style="background:#3490dc; color:white; text-align:left;">
            <th style="padding:10px; border:1px solid #ddd;">Name</th>
            <th style="padding:10px; border:1px solid #ddd;">Email</th>
            <th style="padding:10px; border:1px solid #ddd;">Phone</th>
            <th style="padding:10px; border:1px solid #ddd;">Tin nhắn</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr style="border-bottom:1px solid #ddd; transition: background 0.2s;">
            <td style="padding:10px;">{{ $user->name }}</td>
            <td style="padding:10px;">{{ $user->email }}</td>
            <td style="padding:10px;">{{ $user->phone }}</td>
            <td style="padding:10px; vertical-align: top;">

               
                <form action="{{ route('message.store', $user->id) }}" method="POST" style="margin-bottom:10px;">
                    @csrf
                    <textarea name="content" rows="2" placeholder="Nhập tin nhắn..." style="
                        width:100%; padding:6px; border:1px solid #ccc; border-radius:4px; resize:none;
                    "></textarea><br>
                    <button type="submit" style="
                        margin-top:5px;
                        padding:6px 12px;
                        background:#38c172; 
                        color:white; 
                        border:none; 
                        border-radius:4px;
                        cursor:pointer;
                        transition: background 0.3s;
                    " onmouseover="this.style.background='#2f9e5a';" onmouseout="this.style.background='#38c172';">Gửi</button>
                </form>

               
                @foreach(Auth::user()->sentMessages()->where('receiver_id', $user->id)->latest()->get() as $message)
                    <div style="border:1px solid #ccc; margin-top:5px; padding:5px; border-radius:6px; background:#f9f9f9;">
                        <form action="{{ route('message.update', $message->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <textarea name="content" rows="2" style="
                                width:100%; padding:6px; border:1px solid #ccc; border-radius:4px; resize:none;
                            ">{{ $message->content }}</textarea><br>
                            <button type="submit" style="
                                margin-top:5px;
                                padding:4px 10px;
                                background:#3490dc; 
                                color:white; 
                                border:none; 
                                border-radius:4px;
                                cursor:pointer;
                                transition: background 0.3s;
                            " onmouseover="this.style.background='#2176bd';" onmouseout="this.style.background='#3490dc';">Sửa</button>
                        </form>
                        <form action="{{ route('message.destroy', $message->id) }}" method="POST" style="margin-top:5px;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="
                                padding:4px 10px;
                                background:#e3342f; 
                                color:white; 
                                border:none; 
                                border-radius:4px; 
                                cursor:pointer;
                                transition: background 0.3s;
                            " onmouseover="this.style.background='#c82333';" onmouseout="this.style.background='#e3342f';">Xóa</button>
                        </form>
                    </div>
                @endforeach

            </td>
        </tr>
        @endforeach
    </tbody>
</table>
