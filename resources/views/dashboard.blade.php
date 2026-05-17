<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Real-time Chat Room') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex text-gray-900" style="height: 600px;">
                
                <!-- Sidebar: Daftar User -->
                <div class="w-1/3 border-r p-4 overflow-y-auto bg-gray-50">
                    <h3 class="font-bold mb-4 text-lg border-b pb-2 text-gray-700">Daftar Pengguna</h3>
                    <ul>
                        @foreach($users as $user)
                            <li class="p-3 bg-white mb-2 rounded shadow-sm cursor-pointer hover:bg-blue-50 transition border border-gray-100" 
                                onclick="selectUser({{ $user->id }}, '{{ $user->name }}')">
                                <span class="font-medium text-gray-800">{{ $user->name }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Box Chat -->
                <div class="w-2/3 flex flex-col justify-between p-4 bg-white">
                    <div id="chat-header" class="font-bold text-lg border-b pb-2 text-gray-700">Pilih user untuk mulai chat</div>
                    
                    <!-- Tempat Pesan -->
                    <div id="chat-box" class="flex-1 my-4 p-4 bg-gray-50 rounded-lg overflow-y-auto space-y-3 flex flex-col border">
                        <div class="text-gray-400 text-center my-auto">Silakan pilih salah satu pengguna di sebelah kiri untuk memulai obrolan.</div>
                    </div>

                    <!-- Input Form -->
                    <div class="flex gap-2 pt-2 border-t">
                        <input type="text" id="message-input" class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:border-blue-500" placeholder="Ketik pesan...">
                        <button onclick="sendMessage()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition">Kirim</button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- SCRIPT LOGIKA REAL-TIME CHAT -->
    <script>
        let currentReceiverId = null;
        const currentUserId = {{ Auth::id() }};

        // 1. Pilih User & Ambil Riwayat Chat (AJAX)
        function selectUser(id, name) {
            currentReceiverId = id;
            document.getElementById('chat-header').innerText = "Chat dengan " + name;
            document.getElementById('chat-box').innerHTML = '<div class="text-gray-400 text-center my-auto">Memuat pesan...</div>';
            
            fetch(`/messages/${id}`)
                .then(res => res.json())
                .then(messages => {
                    document.getElementById('chat-box').innerHTML = ""; // Bersihkan text memuat
                    if(messages.length === 0) {
                        document.getElementById('chat-box').innerHTML = '<div class="text-gray-400 text-center my-auto">Belum ada obrolan. Mulai sapa mereka!</div>';
                    } else {
                        messages.forEach(msg => appendMessage(msg));
                    }
                });
        }

        // 2. Fungsi tempel pesan ke dalam Box Chat
        function appendMessage(msg) {
            const chatBox = document.getElementById('chat-box');
            
            // Hapus placeholder teks jika ada
            if (chatBox.querySelector('.text-gray-400')) {
                chatBox.innerHTML = "";
            }

            const div = document.createElement('div');
            
            // Atur posisi balon chat kiri/kanan
            if(msg.sender_id === currentUserId) {
                div.className = "p-2 px-4 rounded-lg max-w-xs bg-blue-600 text-white self-end text-left shadow-sm break-words";
            } else {
                div.className = "p-2 px-4 rounded-lg max-w-xs bg-gray-200 text-gray-800 self-start text-left shadow-sm break-words";
            }
            
            div.innerText = msg.message;
            chatBox.appendChild(div);
            chatBox.scrollTop = chatBox.scrollHeight; // Auto scroll ke bawah
        }

        // 3. Kirim Pesan ke Server (AJAX)
function sendMessage() {
    const input = document.getElementById('message-input');
    if(!input.value.trim() || !currentReceiverId) return;

    const messageText = input.value;
    const data = { 
        receiver_id: currentReceiverId, 
        message: messageText 
    };

    // Ambil token CSRF langsung dari meta tag HTML
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    input.value = ""; // Kosongkan input setelah tombol diklik

    fetch('/messages', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken // Menggunakan token yang valid
        },
        body: JSON.stringify(data)
    })
    .then(res => {
        if (!res.ok) {
            throw new Error('Gagal mengirim pesan ke server');
        }
        return res.json();
    })
    .then(res => {
        // Tampilkan pesan di layar kita setelah server sukses menyimpan data
        appendMessage(res.message); 
    })
    .catch(err => {
        console.error(err);
        alert('Gagal mengirim pesan. Silakan cek koneksi atau terminal.');
        input.value = messageText; // Kembalikan teks jika gagal kirim
    });
}

        // 4. MENDENGARKAN WEBSOCKET (Laravel Echo)
        window.addEventListener('DOMContentLoaded', () => {
            if (window.Echo) {
                window.Echo.private(`chat.${currentUserId}`)
                    .listen('MessageSent', (e) => {
                        // Jika sedang membuka chat dari si pengirim, langsung tempel pesannya
                        if(e.message.sender_id === currentReceiverId) {
                            appendMessage(e.message);
                        } else {
                            // Opsional: Notifikasi jika ada pesan masuk dari orang lain
                            alert("Ada pesan baru dari pengguna lain!");
                        }
                    });
            }
        });
    </script>
</x-app-layout>