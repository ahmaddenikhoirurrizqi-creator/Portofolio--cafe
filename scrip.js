const rp = n => "Rp " + n.toLocaleString("id-ID");
const $ = s => document.querySelector(s);

/* ===== DATA (ganti angka di sini sesuai proyek asli) ===== */
const LUAS = 120; // luas proyek contoh, dalam m²

const bahan = [
  { n: "Semen",          k: "Struktur",     v: 450,  u: "sak",    h: 68000,    f: "Perekat utama, bikin beton keras" },
  { n: "Pasir",          k: "Struktur",     v: 40,   u: "m³",     h: 280000,   f: "Campuran beton dan plesteran" },
  { n: "Besi beton",     k: "Struktur",     v: 4000, u: "kg",     h: 14500,    f: "“Tulang” di dalam kolom dan balok" },
  { n: "Bata ringan",    k: "Struktur",     v: 4500, u: "buah",   h: 9000,     f: "Bahan dinding, ringan dan adem" },
  { n: "Baja ringan",    k: "Atap",         v: 120,  u: "m²",     h: 280000,   f: "Rangka atap, anti rayap dan karat" },
  { n: "Genteng metal",  k: "Atap",         v: 140,  u: "m²",     h: 95000,    f: "Penutup atap, tahan bocor" },
  { n: "Keramik lantai", k: "Lantai & Cat", v: 120,  u: "m²",     h: 130000,   f: "Lantai yang mudah dibersihkan" },
  { n: "Cat tembok",     k: "Lantai & Cat", v: 60,   u: "kaleng", h: 210000,   f: "Pelindung sekaligus pemberi warna dinding" },
  { n: "Kabel dan lampu",k: "Listrik",      v: 1,    u: "paket",  h: 38000000, f: "Penerangan dan stopkontak seluruh cafe" }
];

const biaya = [
  { n: "Persiapan dan pondasi", v: 95e6,  d: "Bersihkan lahan, gali tanah, cor pondasi" },
  { n: "Struktur dan dinding",  v: 210e6, d: "Kolom, balok, dan dinding bangunan" },
  { n: "Atap dan plafon",       v: 120e6, d: "Rangka atap, genteng, dan langit-langit" },
  { n: "Lantai dan finishing",  v: 135e6, d: "Keramik, plester, dan pengecatan" },
  { n: "Listrik dan air",       v: 85e6,  d: "Kabel, lampu, pipa, dan toilet" },
  { n: "Interior dan furnitur", v: 150e6, d: "Meja, kursi, bar kopi, dan dekorasi" },
  { n: "Dana cadangan",         v: 55e6,  d: "Untuk kebutuhan tak terduga dan perizinan" }
];

const total = biaya.reduce((a, b) => a + b.v, 0);

/* ===== Data proyek + rincian biaya ===== */
$("#specTotal").textContent = rp(total);
$("#total").textContent = rp(total);

$("#biayaList").innerHTML = biaya.map(b => {
  const p = Math.round(b.v / total * 100);
  return `<div class="row">
    <div class="row-top"><b>${b.n}</b><span>${rp(b.v)} (${p}%)</span></div>
    <div class="bar"><i style="width:${p}%"></i></div>
    <small>${b.d}</small>
  </div>`;
}).join("");

/* ===== Tabel bahan + filter ===== */
function tampilBahan(kategori) {
  const data = bahan.filter(b => kategori === "Semua" || b.k === kategori);
  $("#bahanBody").innerHTML = data.map(b => `<tr>
    <td><b>${b.n}</b><small>${b.f}</small></td>
    <td>${b.v.toLocaleString("id-ID")} ${b.u}</td>
    <td>${rp(b.h)}</td>
    <td>${rp(b.v * b.h)}</td>
  </tr>`).join("");
  $("#bahanTotal").textContent = rp(data.reduce((a, b) => a + b.v * b.h, 0));
}

const kategori = ["Semua", ...new Set(bahan.map(b => b.k))];
$("#filter").innerHTML = kategori
  .map((k, i) => `<button class="chip" aria-pressed="${i === 0}">${k}</button>`)
  .join("");

$("#filter").addEventListener("click", e => {
  if (e.target.tagName !== "BUTTON") return;
  document.querySelectorAll(".chip").forEach(c => c.setAttribute("aria-pressed", "false"));
  e.target.setAttribute("aria-pressed", "true");
  tampilBahan(e.target.textContent);
});
tampilBahan("Semua");

/* ===== Kalkulator perkiraan biaya ===== */
function hitung() {
  const luas = Number($("#luas").value) || 0;
  const hasil = Math.round(luas * total / LUAS / 1e5) * 1e5;
  $("#hasil").textContent = rp(hasil);
}
$("#luas").addEventListener("input", hitung);
hitung();

/* ===== Menu HP/tablet ===== */
$("#burger").addEventListener("click", () => $("#menu").classList.toggle("open"));
$("#menu").addEventListener("click", e => {
  if (e.target.tagName === "A") $("#menu").classList.remove("open");
});