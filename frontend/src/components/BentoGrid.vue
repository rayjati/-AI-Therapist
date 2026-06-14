<template>
  <div class="min-h-screen bg-[#050505] text-white selection:bg-emerald-500/30">
    <!-- Dekorasi Latar Belakang (Mesh Gradient) -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
      <div
        class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-emerald-500/5 blur-[120px] rounded-full"
      ></div>
      <div
        class="absolute top-[20%] -right-[5%] w-[30%] h-[30%] bg-indigo-500/5 blur-[120px] rounded-full"
      ></div>
    </div>

    <div class="container mx-auto p-6 md:p-12 relative z-10">
      <!-- Header Section -->
      <header class="mb-16 opacity-0 header-anim translate-y-4">
        <div class="flex items-center gap-2 mb-2">
          <span
            class="px-2 py-1 rounded bg-emerald-500/10 text-emerald-500 text-[10px] font-black uppercase tracking-[0.2em]"
            >System Active</span
          >
          <div class="w-1 h-1 rounded-full bg-emerald-500 animate-pulse"></div>
        </div>
        <h1 class="text-6xl font-black tracking-tighter leading-none italic">
          MindPulse
          <span
            class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-teal-500"
            >AI</span
          >
        </h1>
        <p
          class="text-slate-400 mt-4 text-sm font-medium max-w-xs leading-relaxed"
        >
          Welcome back, Ray. Your neural sanctuary is calibrated and ready.
        </p>
      </header>

      <!-- Modern Bento Grid -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 auto-rows-[200px]">
        <!-- AI Chat (Large) -->
        <div class="md:col-span-2 md:row-span-3 bento-item opacity-0 scale-95">
          <AIChatCard @message-sent="refreshMood" />
        </div>

        <!-- Mood Tracker (Square) -->
        <div class="md:col-span-2 md:row-span-1 bento-item opacity-0 scale-95">
          <MoodCard ref="moodCardRef" />
        </div>

        <!-- Stress Level (Modern Analytics) -->
        <div
          class="md:col-span-2 md:row-span-1 bento-item opacity-0 scale-95 bg-gradient-to-br from-indigo-600 to-violet-900 rounded-[2.5rem] p-8 flex flex-col justify-between group overflow-hidden relative"
        >
          <div
            class="absolute top-0 right-0 p-8 opacity-10 group-hover:opacity-20 transition-opacity"
          >
            <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24">
              <path
                d="M13 3v6h8V3h-8zm6 4h-4V5h4v2zm-6 4v10h8V11h-8zm6 8h-4v-6h4v6zm-12-8h8V3H1V11h8zm-6-2V5h4v4H3zm0 12h4v-6H3v6zm10 0h4v-6h-4v6z"
              />
            </svg>
          </div>
          <div class="relative z-10">
            <h3
              class="text-white/60 text-xs font-black uppercase tracking-widest mb-1"
            >
              Neural Load
            </h3>
            <p class="text-3xl font-black italic">LOW STRESS</p>
          </div>
          <div class="relative z-10">
            <div
              class="flex justify-between text-[10px] font-bold mb-2 text-white/50"
            >
              <span>0%</span>
              <span>100%</span>
            </div>
            <div
              class="h-3 bg-black/20 rounded-full p-1 border border-white/10 overflow-hidden"
            >
              <div
                class="bg-white h-full w-[30%] rounded-full shadow-[0_0_15px_rgba(255,255,255,0.5)]"
              ></div>
            </div>
          </div>
        </div>

        <!-- Sleep Log (Minimalist) -->
        <div
          class="md:col-span-1 md:row-span-1 bento-item opacity-0 scale-95 bg-[#0A0A0A] border border-white/5 rounded-[2.5rem] p-8 flex flex-col justify-between hover:border-emerald-500/30 transition-all duration-500"
        >
          <span class="text-emerald-500 text-xl">🌙</span>
          <div>
            <p class="text-4xl font-black italic tracking-tighter">
              7.5<span
                class="text-sm font-medium text-slate-500 not-italic ml-1"
                >hrs</span
              >
            </p>
            <p
              class="text-[10px] text-slate-500 font-black uppercase tracking-widest mt-1"
            >
              Deep Sleep
            </p>
          </div>
        </div>

        <!-- Quick Action (Glass Button) -->
        <div
          class="md:col-span-1 md:row-span-1 bento-item opacity-0 scale-95 bg-emerald-500 rounded-[2.5rem] p-8 flex flex-col justify-between group cursor-pointer hover:shadow-[0_0_40px_rgba(16,185,129,0.3)] transition-all duration-500"
        >
          <div
            class="bg-black/10 w-10 h-10 rounded-full flex items-center justify-center text-slate-900 group-hover:scale-110 transition-transform"
          >
            <svg
              class="w-6 h-6"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="3"
                d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"
              ></path>
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="3"
                d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
              ></path>
            </svg>
          </div>
          <p
            class="text-slate-950 font-black text-xs uppercase tracking-widest leading-tight"
          >
            Begin Mind<br />Meditation
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import gsap from "gsap";
import MoodCard from "./MoodCard.vue";
import AIChatCard from "./AIChatCard.vue";

const moodCardRef = ref(null);

const refreshMood = () => {
  if (moodCardRef.value) {
    moodCardRef.value.fetchLastMood();
  }
};

onMounted(() => {
  const tl = gsap.timeline();

  tl.to(".header-anim", {
    opacity: 1,
    y: 0,
    duration: 1.2,
    ease: "expo.out",
  }).to(
    ".bento-item",
    {
      opacity: 1,
      y: 0,
      scale: 1,
      duration: 1,
      stagger: 0.15,
      ease: "expo.out",
    },
    "-=0.8",
  );
});
</script>

<style scoped>
.bento-item {
  transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
}
.bento-item:hover {
  transform: translateY(-5px) scale(1.01);
}
</style>
