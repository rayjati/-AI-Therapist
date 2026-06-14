<template>
  <!-- Container utama dengan efek Glassmorphism -->
  <div
    class="relative overflow-hidden bento-card rounded-3xl p-6 flex flex-col justify-between shadow-2xl h-full border border-white/10 transition-all duration-700 group"
    :class="moodStyles.bg"
  >
    <!-- Dekorasi cahaya di latar belakang (Glow Effect) -->
    <div
      class="absolute -top-10 -right-10 w-32 h-32 blur-[50px] rounded-full transition-colors duration-700"
      :class="moodStyles.glow"
    ></div>

    <div class="relative z-10 flex justify-between items-start">
      <div>
        <h3
          class="font-bold uppercase tracking-widest text-[10px] text-white/60 mb-1"
        >
          Emotional Pulse
        </h3>
        <div class="flex items-center gap-2">
          <div
            class="w-2 h-2 rounded-full animate-pulse"
            :class="moodStyles.accent"
          ></div>
          <span class="text-xs font-medium text-white/80">Live Tracking</span>
        </div>
      </div>
      <div
        class="bg-white/10 backdrop-blur-md p-2 rounded-2xl border border-white/10 group-hover:scale-110 transition-transform"
      >
        <span class="text-2xl drop-shadow-md">{{ moodEmoji }}</span>
      </div>
    </div>

    <div class="relative z-10">
      <h2
        class="text-5xl font-black tracking-tighter text-white mb-2 drop-shadow-lg italic uppercase leading-none"
      >
        {{ currentMood }}
      </h2>
      <div
        class="flex items-center justify-between border-t border-white/10 pt-3"
      >
        <p
          class="text-[10px] font-semibold text-white/40 uppercase tracking-widest"
        >
          Sync Status
        </p>
        <p class="text-[10px] font-bold text-white/80 italic">
          {{ lastSync }}
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, defineExpose } from "vue";
import axios from "axios";

const currentMood = ref("CALM");
const lastSync = ref("Now");

/**
 * Mood Styles Mapping:
 * Mengatur perpaduan warna gradient, glow, dan accent secara dinamis.
 */
const moodStyles = computed(() => {
  const styles = {
    CALM: {
      bg: "bg-gradient-to-br from-emerald-600 to-teal-900",
      glow: "bg-emerald-400/40",
      accent: "bg-emerald-400",
    },
    HAPPY: {
      bg: "bg-gradient-to-br from-amber-400 to-orange-700",
      glow: "bg-yellow-300/40",
      accent: "bg-yellow-300",
    },
    SAD: {
      bg: "bg-gradient-to-br from-blue-600 to-indigo-950",
      glow: "bg-blue-400/40",
      accent: "bg-blue-300",
    },
    ANXIOUS: {
      bg: "bg-gradient-to-br from-rose-500 to-red-900",
      glow: "bg-rose-400/40",
      accent: "bg-rose-400",
    },
    TIRED: {
      bg: "bg-gradient-to-br from-slate-700 to-slate-950",
      glow: "bg-slate-400/30",
      accent: "bg-slate-500",
    },
  };
  return styles[currentMood.value] || styles.CALM;
});

const moodEmoji = computed(() => {
  const emojis = {
    CALM: "✨",
    HAPPY: "☀️",
    SAD: "🌧️",
    ANXIOUS: "🌊",
    TIRED: "🌙",
  };
  return emojis[currentMood.value] || "✨";
});

const fetchLastMood = async () => {
  try {
    const response = await axios.get(
      "http://127.0.0.1:8000/api/chat/last-mood",
    );
    currentMood.value = response.data.mood;
    lastSync.value = response.data.updated_at;
  } catch (error) {
    console.error("Gagal mengambil data mood:", error);
  }
};

defineExpose({ fetchLastMood });
onMounted(() => {
  fetchLastMood();
});
</script>

<style scoped>
.bento-card {
  /* Memberikan efek kedalaman ekstra pada kartu */
  backface-visibility: hidden;
  transform: translateZ(0);
}
</style>
