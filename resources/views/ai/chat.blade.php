@extends('layouts.app')

@section('title', 'AI Assistant')

@section('content')
<div class="container">
    <div class="ai-chat-page">
        <div class="ai-chat-head">
            <div class="ai-chat-icon">
                <i data-lucide="bot"></i>
            </div>

            <div>
                <p>WorkerPro AI</p>
                <h1>AI Career Assistant</h1>
                <span>Tanya seputar karier, skill, pelatihan, lowongan, CV, dan jaminan sosial.</span>
            </div>
        </div>

        <div id="chatBox" class="ai-chat-box">
            <div class="ai-message bot intro-message">
    <strong>Halo {{ auth()->user()->name ?? 'User' }} 👋</strong>
    <span>Saya AI Assistant WorkerPro. Mau tanya tentang karier, skill, pelatihan, atau pekerjaan?</span>
</div>
        </div>

        <form id="chatForm" class="ai-chat-form">
            @csrf

            <input
                id="messageInput"
                type="text"
                placeholder="Tulis pertanyaan Anda..."
                autocomplete="off"
            >

            <button type="submit">
                <i data-lucide="send"></i>
            </button>
        </form>
    </div>
</div>

<style>
.ai-chat-page{
    max-width:820px;
    margin:24px auto;
    background:#fff;
    border:1px solid #e7eaf0;
    border-radius:24px;
    padding:22px;
    box-shadow:0 18px 50px rgba(15,23,42,.08);
}

.ai-chat-head{
    display:flex;
    align-items:center;
    gap:16px;
    padding-bottom:18px;
    border-bottom:1px solid #eef1f6;
}

.ai-chat-icon{
    width:58px;
    height:58px;
    border-radius:18px;
    display:grid;
    place-items:center;
    color:#fff;
    background:linear-gradient(135deg,#145cff,#9d25ff);
    flex:0 0 auto;
}

.ai-chat-icon svg{
    width:28px;
    height:28px;
}

.ai-chat-head p{
    margin:0 0 4px;
    color:#7c3aed;
    font-size:12px;
    font-weight:900;
    letter-spacing:.08em;
    text-transform:uppercase;
}

.ai-chat-head h1{
    margin:0;
    font-size:28px;
    color:#0f172a;
}

.ai-chat-head span{
    color:#64748b;
    font-size:14px;
}

.ai-chat-box{
    min-height:430px;
    max-height:520px;
    overflow-y:auto;
    display:flex;
    flex-direction:column;
    gap:12px;
    padding:22px 4px;
}

.ai-message{
    max-width:78%;
    padding:13px 15px;
    border-radius:18px;
    line-height:1.55;
    font-size:14px;
    white-space:pre-wrap;
}

.ai-message.bot{
    align-self:flex-start;
    background:#f1f5f9;
    color:#0f172a;
    border-top-left-radius:6px;
}

.ai-message.user{
    align-self:flex-end;
    background:linear-gradient(135deg,#145cff,#9d25ff);
    color:#fff;
    border-top-right-radius:6px;
}

.ai-message.loading{
    color:#64748b;
    font-style:italic;
}

.ai-chat-form{
    display:flex;
    gap:10px;
    border-top:1px solid #eef1f6;
    padding-top:16px;
}

.ai-chat-form input{
    flex:1;
    height:52px;
    border:1px solid #d7dde6;
    border-radius:16px;
    padding:0 16px;
    outline:none;
    font-weight:600;
}

.ai-chat-form input:focus{
    border-color:#8b5cf6;
    box-shadow:0 0 0 4px rgba(139,92,246,.12);
}

.ai-chat-form button{
    width:56px;
    height:52px;
    border:0;
    border-radius:16px;
    color:#fff;
    background:linear-gradient(135deg,#145cff,#9d25ff);
    display:grid;
    place-items:center;
    cursor:pointer;
}

.ai-chat-form button svg{
    width:22px;
    height:22px;
}

@media(max-width:720px){
    .ai-chat-page{
        margin:12px auto;
        padding:18px;
        border-radius:20px;
    }

    .ai-chat-head{
        align-items:flex-start;
    }

    .ai-chat-head h1{
        font-size:23px;
    }

    .ai-message{
        max-width:90%;
    }

    .ai-chat-box{
        min-height:390px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.lucide) {
        lucide.createIcons();
    }

    const form = document.getElementById('chatForm');
    const input = document.getElementById('messageInput');
    const chatBox = document.getElementById('chatBox');

    function addMessage(text, type = 'bot', loading = false) {
        const div = document.createElement('div');
        div.className = 'ai-message ' + type + (loading ? ' loading' : '');
        div.innerText = text;
        chatBox.appendChild(div);
        chatBox.scrollTop = chatBox.scrollHeight;
        return div;
    }

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const message = input.value.trim();

        if (!message) return;

        addMessage(message, 'user');
        input.value = '';

        const loadingMessage = addMessage('AI sedang mengetik...', 'bot', true);

        try {
            const response = await fetch("{{ route('ai.chat.ask') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                },
                body: JSON.stringify({
                    message: message,
                }),
            });

            const data = await response.json();

            loadingMessage.classList.remove('loading');
            loadingMessage.innerText = data.reply || 'Maaf, AI belum bisa menjawab.';
        } catch (error) {
            loadingMessage.classList.remove('loading');
            loadingMessage.innerText = 'Terjadi error saat menghubungi AI.';
        }
    });
});
</script>
@endsection