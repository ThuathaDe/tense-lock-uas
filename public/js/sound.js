window.SFX = {
  ctx: null,
  on: true,
  init() {
    if (!this.ctx && (window.AudioContext || window.webkitAudioContext)) {
      const Ctx = window.AudioContext || window.webkitAudioContext;
      this.ctx = new Ctx();
    }
    if (this.ctx && this.ctx.state === 'suspended') {
      this.ctx.resume();
    }
  },
  tone(freq, dur, type = 'sine', delay = 0, vol = 0.12) {
    if (!this.on) return;
    this.init();
    if (!this.ctx) return;
    const o = this.ctx.createOscillator();
    const g = this.ctx.createGain();
    o.type = type;
    o.frequency.setValueAtTime(freq, this.ctx.currentTime + delay);
    g.gain.setValueAtTime(vol, this.ctx.currentTime + delay);
    g.gain.exponentialRampToValueAtTime(0.001, this.ctx.currentTime + delay + dur);
    o.connect(g);
    g.connect(this.ctx.destination);
    o.start(this.ctx.currentTime + delay);
    o.stop(this.ctx.currentTime + delay + dur);
  },
  ok() {
    this.tone(587.33, 0.1, 'triangle', 0);
    this.tone(880, 0.18, 'triangle', 0.08);
  },
  err() {
    this.tone(200, 0.14, 'sawtooth', 0, 0.08);
    this.tone(160, 0.2, 'sawtooth', 0.1, 0.08);
  },
  win() {
    [523.25, 659.25, 783.99, 1046.5].forEach((f, i) => {
      this.tone(f, 0.2, 'triangle', i * 0.09);
    });
  }
};
