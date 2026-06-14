<template>
  <div
    class="bento-card bg-slate-900/40 backdrop-blur-xl border border-white/5 rounded-3xl p-6 flex flex-col h-full shadow-[0_20px_50px_rgba(0,0,0,0.3)] relative overflow-hidden group"
  >
    <!-- Glass Decoration Layer -->
    <div
      class="absolute -top-20 -left-20 w-40 h-40 bg-emerald-500/10 blur-[80px] rounded-full"
    ></div>

    <!-- Header Section -->
    <div class="relative z-10 flex items-center justify-between mb-6">
      <div class="flex items-center gap-3">
        <div class="relative">
          <div
            class="w-10 h-10 bg-gradient-to-tr from-emerald-500 to-teal-400 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-500/20"
          >
            <span class="text-slate-900 text-xl">🧠</span>
          </div>
          <div
            class="absolute -bottom-1 -right-1 w-4 h-4 bg-slate-900 rounded-full flex items-center justify-center"
          >
            <div
              class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"
            ></div>
          </div>
        </div>
        <div>
          <h3 class="text-sm font-bold text-white tracking-tight">
            AI Therapist
          </h3>
          <p
            class="text-[10px] text-emerald-500/70 uppercase font-black tracking-widest"
          >
            Online Analysis
          </p>
        </div>
      </div>
      <button class="text-white/20 hover:text-white/60 transition-colors">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-5 w-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"
          />
        </svg>
      </button>
    </div>

    <!-- Chat History Section -->
    <div
      ref="chatContainer"
      class="flex-grow relative z-10 pr-2 overflow-y-auto space-y-6 scrollbar-hide mb-6 custom-scrollbar"
    >
      <div
        v-for="(chat, index) in chatHistory"
        :key="index"
        class="flex flex-col"
        :class="chat.role === 'user' ? 'items-end' : 'items-start'"
      >
        <div
          class="max-w-[85%] px-4 py-3 rounded-2xl text-sm leading-relaxed transition-all duration-300"
          :class="
            chat.role === 'user'
              ? 'bg-emerald-500 text-slate-900 font-medium rounded-tr-none shadow-lg shadow-emerald-500/10'
              : 'bg-white/5 border border-white/5 text-slate-300 rounded-tl-none backdrop-blur-sm'
          "
        >
          {{ chat.text }}
        </div>
        <span
          class="text-[9px] mt-1 text-slate-600 uppercase font-bold tracking-tighter"
        >
          {{ chat.role === "user" ? "You" : "MindPulse AI" }}
        </span>
      </div>

      <!-- Thinking Indicator -->
      <div
        v-if="isLoading"
        class="flex items-center gap-2 text-emerald-500/50 italic text-[10px] font-bold tracking-widest uppercase ml-1"
      >
        <span class="flex gap-1">
          <span
            class="w-1 h-1 bg-emerald-500 rounded-full animate-bounce"
          ></span>
          <span
            class="w-1 h-1 bg-emerald-500 rounded-full animate-bounce [animation-delay:-0.15s]"
          ></span>
          <span
            class="w-1 h-1 bg-emerald-500 rounded-full animate-bounce [animation-delay:-0.3s]"
          ></span>
        </span>
        Analyzing thoughts...
      </div>
    </div>

    <!-- Input Field Section -->
    <div
      class="relative z-10 group-focus-within:scale-[1.02] transition-transform duration-300"
    >
      <input
        v-model="userMsg"
        @keyup.enter="sendMessage"
        type="text"
        placeholder="How are you feeling today, Ray?"
        class="w-full bg-white/5 border border-white/10 rounded-2xl py-4 pl-5 pr-14 text-sm text-white placeholder:text-slate-600 focus:ring-2 focus:ring-emerald-500/50 focus:bg-white/10 transition-all outline-none backdrop-blur-md shadow-inner"
        :disabled="isLoading"
      />
      <button
        @click="sendMessage"
        class="absolute right-2 top-2 bottom-2 px-4 bg-emerald-500 rounded-xl text-slate-900 hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/20"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-4 w-4"
          viewBox="0 0 20 20"
          fill="currentColor"
        >
          <path
            d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"
          />
        </svg>
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, nextTick, defineEmits } from "vue";
import axios from "axios";

const emit = defineEmits(["message-sent"]);
const userMsg = ref("");
const isLoading = ref(false);
const chatContainer = ref(null);

const chatHistory = ref([
  {
    role: "assistant",
    text: "Halo Ray, apa yang sedang mengganggumu hari ini?",
  },
]);

const scrollToBottom = async () => {
  await nextTick();
  if (chatContainer.value) {
    chatContainer.value.scrollTo({
      top: chatContainer.value.scrollHeight,
      behavior: "smooth",
    });
  }
};

const fetchHistory = async () => {
  try {
    const response = await axios.get("http://127.0.0.1:8000/api/chat/history");
    if (response.data.length > 0) {
      const history = [];
      response.data.forEach((msg) => {
        history.push({ role: "user", text: msg.user_message });
        history.push({ role: "assistant", text: msg.ai_response });
      });
      chatHistory.value = history;
      scrollToBottom();
    }
  } catch (error) {
    console.error("Gagal memuat history:", error);
  }
};

onMounted(() => {
  fetchHistory();
});

const sendMessage = async () => {
  if (!userMsg.value.trim() || isLoading.value) return;

  const currentMsg = userMsg.value;
  chatHistory.value.push({ role: "user", text: currentMsg });
  userMsg.value = "";
  isLoading.value = true;
  await scrollToBottom();

  try {
    const response = await axios.post("http://127.0.0.1:8000/api/chat", {
      message: currentMsg,
    });

    chatHistory.value.push({ role: "assistant", text: response.data.reply });
    emit("message-sent");
    await scrollToBottom();
  } catch (error) {
    chatHistory.value.push({
      role: "assistant",
      text: "Maaf, sepertinya aku butuh waktu lebih. Coba lagi ya.",
    });
  } finally {
    isLoading.value = false;
  }
};
</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
  width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
  background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background: rgba(255, 255, 255, 0.05);
  border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: rgba(16, 185, 129, 0.2);
}
</style>
