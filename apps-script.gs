// Tempel di Spreadsheet > Extensions > Apps Script (bukan dijalankan di VS Code)
const TOKEN = 'tix-space-303674';
const tab = n => SpreadsheetApp.getActive().getSheetByName(n);
const teks = v => typeof v === 'string' ? "'" + v : v;

function doPost(e) {
  const q = JSON.parse(e.postData.contents);
  if (q.token !== TOKEN) return out({ok: false});
  const lock = LockService.getScriptLock();
  lock.waitLock(10000);
  try { return out(proses(q.action, q.data)); }
  finally { lock.releaseLock(); }
}
function out(o) {
  return ContentService.createTextOutput(JSON.stringify(o))
    .setMimeType(ContentService.MimeType.JSON);
}
function baris(s, id) {
  const i = s.getDataRange().getValues().findIndex(r => r[0] == id);
  return i > 0 ? i + 1 : 0;
}
function proses(action, d) {
  if (action === 'read') {
    const [head, ...rows] = tab(d.tab).getDataRange().getValues();
    return {ok: true, data: rows.map(r =>
      Object.fromEntries(head.map((h, i) => [h, r[i]])))};
  }
  if (action === 'insert') {
    tab(d.tab).appendRow(d.row.map(teks));
    return {ok: true};
  }
  if (action === 'update') {
    const s = tab(d.tab), b = baris(s, d.id);
    if (!b) return {ok: false};
    s.getRange(b, d.kolom).setValue(teks(d.nilai));
    return {ok: true};
  }
  const c = tab('concerts'), t = tab('transactions');
  if (action === 'pesan') {
    const b = baris(c, d.concert_id), qty = Number(d.qty);
    if (!b || !Number.isInteger(qty) || qty < 1 || qty > 4) return {ok: false};
    const k = c.getRange(b, 1, 1, 10).getValues()[0];
    if (k[9] !== 'aktif' || k[7] - k[8] < qty) return {ok: false};
    c.getRange(b, 9).setValue(k[8] + qty);
    t.appendRow(['TIX-' + Date.now(), d.user_id, d.concert_id, qty, k[6] * qty,
      teks(d.bukti), '', new Date(), 'Menunggu', 'Belum']);
    return {ok: true};
  }
  const b = baris(t, d.kode);
  if (!b) return {ok: false};
  const r = t.getRange(b, 1, 1, 10).getValues()[0];
  if (action === 'verifikasi' && r[8] === 'Menunggu') {
    if (!['Lunas', 'Ditolak'].includes(d.status)) return {ok: false};
    t.getRange(b, 9).setValue(d.status);
    t.getRange(b, 7).setValue(teks(d.catatan || ''));
    if (d.status === 'Ditolak') {
      const s = c.getRange(baris(c, r[2]), 9);
      s.setValue(s.getValue() - r[3]);
    }
    return {ok: true};
  }
  if (action === 'checkin' && r[8] === 'Lunas' && r[9] === 'Belum') {
    t.getRange(b, 10).setValue('Sudah');
    return {ok: true};
  }
  return {ok: false};
}
