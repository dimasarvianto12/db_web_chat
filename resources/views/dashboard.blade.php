<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Aplikasi Chat Real-time PRO') }}
            </h2>
            <button onclick="toggleGroupModal(true)" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-bold text-sm transition shadow">
                ➕ Buat Grup Baru
            </button>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl flex text-gray-900" style="height: 600px;">
                
                <div class="w-1/3 border-r border-gray-200 flex flex-col bg-gray-50 p-4 space-y-4">
                    <h1 class="text-xl font-bold">Obrolan</h1>
                    
                    <div class="overflow-y-auto max-h-48 border-b border-gray-200 pb-3">
                        <h3 class="text-xs font-semibold text-gray-500 uppercase mb-2">👥 Daftar Grup Anda</h3>
                        @if($groups->isEmpty())
                            <p class="text-xs text-gray-400 italic">Anda belum bergabung di grup manapun.</p>
                        @endif
                        @foreach($groups as $group)
                            <button type="button" onclick="selectGroup({{ $group->id }}, '{{ $group->name }}', {{ $group->creator_id }})" class="w-full bg-blue-50 border border-blue-200 p-3 rounded-lg text-left mb-2 hover:bg-blue-100 transition flex items-center justify-between">
                                <span class="font-semibold text-blue-900">📢 {{ $group->name }}</span>
                                @if($group->creator_id === Auth::id())
                                    <span class="text-[10px] bg-blue-600 text-white px-2 py-0.5 rounded-full font-bold">Admin</span>
                                @endif
                            </button>
                        @endforeach
                    </div>

                    <div class="flex-1 overflow-y-auto">
                        <h3 class="text-xs font-semibold text-gray-500 uppercase mb-2 flex justify-between">
                            <span>👤 Daftar Pengguna</span>
                            <span id="online-count" class="text-blue-600 font-normal normal-case">0 online</span>
                        </h3>
                        @foreach($users as $user)
                            <button type="button" onclick="selectUser({{ $user->id }}, '{{ $user->name }}')" class="w-full bg-white border border-gray-200 p-3 rounded-lg text-left mb-2 hover:bg-gray-100 transition flex items-center justify-between">
                                <span class="font-semibold text-gray-800">{{ $user->name }}</span>
                                <span id="status-user-{{ $user->id }}" class="h-3 w-3 rounded-full bg-gray-400 border border-white"></span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="w-2/3 flex flex-col justify-between bg-white p-4">
                    <div class="border-b border-gray-200 pb-3 flex justify-between items-center">
                        <div>
                            <h3 id="chat-header-name" class="font-bold text-lg text-gray-800">Silakan pilih obrolan</h3>
                            <p id="chat-status" class="text-xs text-gray-500">Pilih teman atau grup di sebelah kiri</p>
                        </div>
                        <div id="admin-tools" class="hidden">
                            <select id="invite-user-select" class="text-xs border-gray-300 rounded-lg p-1.5 mr-1">
                                <option value="">-- Pilih User --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                            <button onclick="addUserToGroup()" class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-2 rounded-lg font-bold transition">
                                ➕ Undang
                            </button>
                        </div>
                    </div>

                    <div id="chat-box" class="flex-1 my-4 p-4 bg-gray-100 rounded-lg overflow-y-auto space-y-2 flex flex-col">
                        <div class="text-gray-400 text-center my-auto">Belum ada obrolan yang dipilih.</div>
                    </div>

                    <div class="flex gap-2">
                        <input type="text" id="message-input" class="flex-1 border border-gray-300 rounded-lg px-4 py-2" placeholder="Ketik pesan..." onkeypress="if(event.key === 'Enter') sendMessage()">
                        <button onclick="sendMessage()" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-700">Kirim</button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div id="groupModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-6 w-96 shadow-2xl">
            <h3 class="text-lg font-bold mb-4">Buat Grup Chat Baru</h3>
            <form action="{{ route('groups.create') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Grup</label>
                    <input type="text" name="name" required class="w-full border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200" placeholder="Contoh: Tim Developer">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="toggleGroupModal(false)" class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg text-sm font-bold">Batal</button>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentReceiverId = null;
        let currentGroupId = null;
        let currentGroupCreatorId = null;
        const currentUserId = {{ Auth::id() }};
        let usersMap = {};

        @foreach($users as $user)
            usersMap[{{ $user->id }}] = "{{ $user->name }}";
        @endforeach
        usersMap[currentUserId] = "Anda";

        // Kontrol Modal
        function toggleGroupModal(show) {
            document.getElementById('groupModal').classList.toggle('hidden', !show);
        }

        // Pilih User Chat Privat
        function selectUser(id, name) {
            currentGroupId = null;
            currentGroupCreatorId = null;
            currentReceiverId = id;
            document.getElementById('admin-tools').classList.add('hidden'); // Sembunyikan tombol undang
            
            document.getElementById('chat-header-name').innerText = "Chat dengan: " + name;
            document.getElementById('chat-status').innerText = "Pesan Pribadi";
            
            loadMessages('/messages/' + id, false);
        }

        // Pilih Obrolan Grup Dinamis
        function selectGroup(id, name, creatorId) {
            currentReceiverId = null;
            currentGroupId = id;
            currentGroupCreatorId = creatorId;

            // Munculkan panel undang hanya jika yang membuka grup adalah admin pembuatnya
            if (creatorId === currentUserId) {
                document.getElementById('admin-tools').classList.remove('hidden');
            } else {
                document.getElementById('admin-tools').classList.add('hidden');
            }

            document.getElementById('chat-header-name').innerText = "Grup: " + name;
            document.getElementById('chat-status').innerText = "Obrolan Publik Grup";

            loadMessages('/group-messages/' + id, true);
        }

        function loadMessages(url, isGroup) {
            const chatBox = document.getElementById('chat-box');
            chatBox.innerHTML = '<div class="text-gray-500 text-center my-auto">Memuat pesan...</div>';

            fetch(url)
                .then(res => res.json())
                .then(messages => {
                    chatBox.innerHTML = "";
                    if (!messages || messages.length === 0) {
                        chatBox.innerHTML = '<div class="text-gray-400 text-center my-auto">Belum ada pesan. Mulai obrolan!</div>';
                    } else {
                        messages.forEach(msg => appendMessage(msg, isGroup));
                    }
                }).catch(err => console.error(err));
        }

        // Kirim Permintaan Tambah Anggota (AJAX)
        function addUserToGroup() {
            const select = document.getElementById('invite-user-select');
            const userId = select.value;
            if (!userId) return alert('Pilih anggota terlebih dahulu!');

            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch(`/groups/${currentGroupId}/add-user`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ user_id: userId })
            })
            .then(res => res.json())
            .then(data => {
                if (data.error) {
                    alert(data.error);
                } else {
                    alert(data.status);
                    select.value = "";
                }
            }).catch(err => console.error(err));
        }

        function appendMessage(msg, isGroupMode) {
            if (!msg || !msg.message) return;
            const chatBox = document.getElementById('chat-box');
            
            if (chatBox.innerText.includes("Belum ada") || chatBox.innerText.includes("Memuat")) {
                chatBox.innerHTML = "";
            }

            const isMine = msg.sender_id === currentUserId;
            const div = document.createElement('div');
            div.style.padding = "8px 12px";
            div.style.borderRadius = "8px";
            div.style.maxWidth = "70%";
            div.style.marginBottom = "5px";
            
            if (isMine) {
                div.style.backgroundColor = "#2563eb";
                div.style.color = "white";
                div.style.alignSelf = "flex-end";
                div.innerText = msg.message;
            } else {
                div.style.backgroundColor = "white";
                div.style.color = "#1f2937";
                div.style.alignSelf = "flex-start";
                div.style.border = "1px solid #e5e7eb";
                
                if (isGroupMode) {
                    let senderName = usersMap[msg.sender_id] || "Pengguna Lain";
                    div.innerHTML = `<strong style="color:#2563eb; display:block; font-size:11px;">${senderName}</strong> ${msg.message}`;
                } else {
                    div.innerText = msg.message;
                }
            }

            chatBox.appendChild(div);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        function sendMessage() {
            const input = document.getElementById('message-input');
            if (!input.value.trim() || (!currentReceiverId && !currentGroupId)) return;

            const text = input.value;
            const data = { message: text, receiver_id: currentReceiverId, group_id: currentGroupId };
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            input.value = "";
            appendMessage({ sender_id: currentUserId, message: text }, currentGroupId !== null);

            fetch('/messages', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify(data)
            });
        }

        // RADAR REAL-TIME MULTI-CHANNEL
        window.addEventListener('DOMContentLoaded', () => {
            if (window.Echo) {
                // Listen Private Chat
                window.Echo.private(`chat.${currentUserId}`)
                    .listen('MessageSent', (e) => {
                        if (e && e.message && e.message.sender_id === currentReceiverId) {
                            appendMessage(e.message, false);
                        }
                    });

                // Listen Seluruh Room Grup yang Diikuti Secara Dinamis
                @foreach($groups as $group)
                    window.Echo.join(`group.{{ $group->id }}`)
                        .listen('GroupMessageSent', (e) => {
                            if (e && e.message && currentGroupId === {{ $group->id }} && e.message.sender_id !== currentUserId) {
                                appendMessage(e.message, true);
                            }
                        });
                @endforeach

                // Online/Offline Presence Status Tracker
                window.Echo.join('online')
                    .here((users) => {
                        const countElem = document.getElementById('online-count');
                        if (countElem) countElem.innerText = `${users.length} online`;
                        users.forEach(u => {
                            let dot = document.getElementById(`status-user-${u.id}`);
                            if (dot) { dot.classList.remove('bg-gray-400'); dot.classList.add('bg-green-500'); }
                        });
                    })
                    .joining((u) => {
                        let dot = document.getElementById(`status-user-${u.id}`);
                        if (dot) { dot.classList.remove('bg-gray-400'); dot.classList.add('bg-green-500'); }
                    })
                    .leaving((u) => {
                        let dot = document.getElementById(`status-user-${u.id}`);
                        if (dot) { dot.classList.remove('bg-green-500'); dot.classList.add('bg-gray-400'); }
                    });
            }
        });
    </script>
</x-app-layout>