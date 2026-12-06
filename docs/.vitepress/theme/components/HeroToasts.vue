<script setup lang="ts">
const toasts = [
  {
    type: "success",
    title: "Toast served!",
    message: "Your profile was saved successfully.",
    icon: "M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm13.707-1.293a1 1 0 0 0-1.414-1.414L11 12.586l-1.793-1.793a1 1 0 0 0-1.414 1.414l2.5 2.5a1 1 0 0 0 1.414 0l4-4Z",
  },
  {
    type: "info",
    title: "Fresh out of the oven",
    message: "A new version is available.",
    icon: "M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm9-3a1 1 0 1 1 2 0 1 1 0 0 1-2 0Zm0 3.5a1 1 0 1 1 2 0V16a1 1 0 1 1-2 0v-3.5Z",
  },
  {
    type: "warning",
    title: "Getting crispy",
    message: "Your storage is almost full.",
    icon: "M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm10-5a1 1 0 0 0-1 1v5a1 1 0 1 0 2 0V8a1 1 0 0 0-1-1Zm0 8a1 1 0 1 0 0 2 1 1 0 0 0 0-2Z",
  },
  {
    type: "error",
    title: "Burnt toast",
    message: "We couldn't process your payment.",
    icon: "M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm10-5a1 1 0 0 0-1 1v5a1 1 0 1 0 2 0V8a1 1 0 0 0-1-1Zm0 8a1 1 0 1 0 0 2 1 1 0 0 0 0-2Z",
  },
  {
    type: "default",
    title: "Just a plain slice",
    message: "Default toasts work too.",
    icon: "M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm9-3a1 1 0 1 1 2 0 1 1 0 0 1-2 0Zm0 3.5a1 1 0 1 1 2 0V16a1 1 0 1 1-2 0v-3.5Z",
  },
];
</script>

<template>
  <div class="hero-toasts" aria-hidden="true">
    <div
      v-for="(toast, i) in toasts"
      :key="toast.type"
      class="hero-toast"
      :class="`hero-toast--${toast.type}`"
      :style="{ '--i': i }"
    >
      <svg
        class="hero-toast__icon"
        xmlns="http://www.w3.org/2000/svg"
        width="24"
        height="24"
        viewBox="0 0 24 24"
        fill="currentColor"
      >
        <path fill-rule="evenodd" clip-rule="evenodd" :d="toast.icon" />
      </svg>
      <div class="hero-toast__body">
        <div class="hero-toast__title">{{ toast.title }}</div>
        <div class="hero-toast__message">{{ toast.message }}</div>
      </div>
      <span class="hero-toast__close">✕</span>
    </div>
  </div>
</template>

<style scoped>
.hero-toasts {
  display: flex;
  flex-direction: column;
  justify-content: center;
  gap: 14px;
  width: 100%;
  max-width: 400px;
  min-height: 420px;
  margin: 0 auto;
}

@media (min-width: 960px) {
  .hero-toasts {
    margin: 0 0 0 auto;
  }
}

.hero-toast {
  --toast-bg: #2f68ff;
  --toast-fg: #fff;
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 14px 16px;
  border-radius: 12px;
  color: var(--toast-fg);
  background: var(--toast-bg);
  box-shadow: 0 10px 25px rgb(0 0 0 / 0.35);
  opacity: 0;
  animation: hero-toast-cycle 9s ease-in-out infinite;
  animation-delay: calc(var(--i) * 0.6s);
}

.hero-toast--success {
  --toast-bg: #16a34a;
}
.hero-toast--info {
  --toast-bg: #209bd7;
}
.hero-toast--warning {
  --toast-bg: #ff8137;
  --toast-fg: #450e05;
}
.hero-toast--error {
  --toast-bg: #dc2626;
}
.hero-toast--default {
  --toast-bg: #231e5f;
  border: 1px solid rgb(83 185 234 / 0.5);
}

.hero-toast__icon {
  flex-shrink: 0;
}
.hero-toast__body {
  flex: 1;
  min-width: 0;
  text-align: left;
}
.hero-toast__title {
  font-weight: 700;
  font-size: 15px;
  line-height: 1.3;
}
.hero-toast__message {
  font-size: 13px;
  line-height: 1.4;
  opacity: 0.9;
}
.hero-toast__close {
  display: grid;
  place-items: center;
  width: 28px;
  height: 28px;
  border-radius: 6px;
  font-size: 12px;
  background: rgb(0 0 0 / 0.18);
}

@keyframes hero-toast-cycle {
  0% {
    opacity: 0;
    transform: translateX(40px);
  }
  8%,
  80% {
    opacity: 1;
    transform: none;
  }
  90%,
  100% {
    opacity: 0;
    transform: translateX(40px);
  }
}

@media (prefers-reduced-motion: reduce) {
  .hero-toast {
    animation: none;
    opacity: 1;
  }
}

@media (max-width: 959px) {
  .hero-toasts {
    min-height: 0;
    margin-top: 2rem;
  }
}
</style>
