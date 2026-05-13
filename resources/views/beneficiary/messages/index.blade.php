@extends('layouts.beneficiary')

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Messages</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Communicate with the Social Welfare Office</p>

            <div class="mt-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden" x-data="messaging()" x-init="init()">
                <div class="grid grid-cols-1 lg:grid-cols-3 min-h-[600px]">
                    <!-- Conversations List -->
                    <div class="lg:col-span-1 border-r border-gray-200 dark:border-gray-700">
                        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                            <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Conversations</h2>
                        </div>
                        <div class="overflow-y-auto max-h-[540px]">
                            <template x-if="loading">
                                <div class="p-6 text-center text-sm text-gray-500 dark:text-gray-400">Loading conversations...</div>
                            </template>
                            <template x-if="!loading && conversations.length === 0">
                                <div class="p-6 text-center text-sm text-gray-500 dark:text-gray-400">No conversations yet</div>
                            </template>
                            <template x-for="conv in conversations" :key="conv.id">
                                <button @@click="selectConversation(conv)" class="w-full text-left px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors border-b border-gray-100 dark:border-gray-700 last:border-0" :class="{'bg-blue-50 dark:bg-blue-900/20': selectedConversation?.id === conv.id}">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-welfare-blue/10 flex items-center justify-center shrink-0">
                                            <span class="text-sm font-bold text-welfare-blue" x-text="conv.name ? conv.name.charAt(0).toUpperCase() : 'S'"></span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between">
                                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate" x-text="conv.name || 'Social Welfare Office'"></p>
                                                <span class="text-xs text-gray-400" x-text="conv.last_message_at ? timeAgo(conv.last_message_at) : ''"></span>
                                            </div>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate mt-0.5" x-text="conv.last_message || 'No messages yet'"></p>
                                        </div>
                                        <span x-show="conv.unread_count > 0" class="w-5 h-5 rounded-full bg-welfare-blue text-white text-xs flex items-center justify-center font-bold" x-text="conv.unread_count"></span>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Message Area -->
                    <div class="lg:col-span-2 flex flex-col">
                        <template x-if="!selectedConversation">
                            <div class="flex-1 flex items-center justify-center p-6">
                                <div class="text-center">
                                    <svg class="mx-auto w-16 h-16 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                    <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">Select a conversation to start messaging</p>
                                    <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Or send a new message to the Social Welfare Office</p>
                                </div>
                            </div>
                        </template>
                        <template x-if="selectedConversation">
                            <div class="flex-1 flex flex-col">
                                <!-- Chat Header -->
                                <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-welfare-blue/10 flex items-center justify-center">
                                            <span class="text-sm font-bold text-welfare-blue" x-text="selectedConversation.name ? selectedConversation.name.charAt(0).toUpperCase() : 'S'"></span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900 dark:text-white" x-text="selectedConversation.name || 'Social Welfare Office'"></p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">Online</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Messages -->
                                <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50/50 dark:bg-gray-900/50" x-ref="messagesContainer" style="max-height: 400px;">
                                    <template x-if="loadingMessages">
                                        <div class="text-center py-8">
                                            <svg class="animate-spin mx-auto w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                            <p class="mt-2 text-xs text-gray-500">Loading messages...</p>
                                        </div>
                                    </template>
                                    <template x-for="msg in messages" :key="msg.id">
                                        <div class="flex" :class="msg.is_from_beneficiary ? 'justify-end' : 'justify-start'">
                                            <div class="max-w-[75%]" :class="msg.is_from_beneficiary ? 'order-1' : 'order-1'">
                                                <div class="px-4 py-2.5 rounded-2xl" :class="msg.is_from_beneficiary ? 'bg-welfare-blue text-white rounded-br-sm' : 'bg-white dark:bg-gray-700 text-gray-900 dark:text-white border border-gray-200 dark:border-gray-600 rounded-bl-sm'">
                                                    <p class="text-sm" x-text="msg.message"></p>
                                                </div>
                                                <div class="flex items-center gap-1 mt-1" :class="msg.is_from_beneficiary ? 'justify-end' : 'justify-start'">
                                                    <span class="text-xs text-gray-400" x-text="formatTime(msg.created_at)"></span>
                                                    <template x-if="msg.is_from_beneficiary">
                                                        <svg class="w-3.5 h-3.5" :class="msg.is_read ? 'text-blue-400' : 'text-gray-300'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                    <div x-ref="scrollBottom"></div>
                                </div>

                                <!-- Input -->
                                <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                                    <form @@submit.prevent="sendMessage()" class="flex items-center gap-2">
                                        <input type="text" x-model="newMessage" placeholder="Type your message..." class="input-field flex-1 py-2.5" :disabled="sending">
                                        <button type="submit" class="p-2.5 rounded-lg bg-welfare-blue text-white hover:bg-blue-800 transition-colors disabled:opacity-50" :disabled="!newMessage.trim() || sending">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
function messaging() {
    return {
        conversations: [],
        selectedConversation: null,
        messages: [],
        newMessage: '',
        loading: true,
        loadingMessages: false,
        sending: false,

        init() {
            this.fetchConversations();
        },

        fetchConversations() {
            this.loading = true;
            fetch('/beneficiary/api/conversations')
                .then(r => r.json())
                .then(data => {
                    this.conversations = data.conversations || [];
                })
                .catch(() => {})
                .finally(() => { this.loading = false; });
        },

        selectConversation(conv) {
            this.selectedConversation = conv;
            this.loadingMessages = true;
            this.messages = [];
            fetch(`/beneficiary/api/conversations/${conv.id}/messages`)
                .then(r => r.json())
                .then(data => {
                    this.messages = data.messages || [];
                    this.$nextTick(() => this.scrollToBottom());
                })
                .catch(() => {})
                .finally(() => { this.loadingMessages = false; });
        },

        sendMessage() {
            if (!this.newMessage.trim() || !this.selectedConversation) return;
            this.sending = true;
            fetch(`/beneficiary/api/conversations/${this.selectedConversation.id}/messages`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ message: this.newMessage })
            })
                .then(r => r.json())
                .then(data => {
                    if (data.message) {
                        this.messages.push(data.message);
                        this.newMessage = '';
                        this.$nextTick(() => this.scrollToBottom());
                    }
                })
                .catch(() => {})
                .finally(() => { this.sending = false; });
        },

        scrollToBottom() {
            const container = this.$refs.messagesContainer;
            if (container) container.scrollTop = container.scrollHeight;
        },

        formatTime(date) {
            if (!date) return '';
            const d = new Date(date);
            return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        },

        timeAgo(date) {
            if (!date) return '';
            const now = new Date();
            const d = new Date(date);
            const diff = Math.floor((now - d) / 1000);
            if (diff < 60) return 'now';
            if (diff < 3600) return Math.floor(diff / 60) + 'm';
            if (diff < 86400) return Math.floor(diff / 3600) + 'h';
            return d.toLocaleDateString([], { month: 'short', day: 'numeric' });
        }
    }
}
</script>

