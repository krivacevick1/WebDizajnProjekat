// Pokretanje: node server.js  (treba Node 18+, nije potreban npm install)
const http = require("http");
const fs = require("fs");
const path = require("path");
const crypto = require("crypto");

const PORT = 3000;
const DB_FILE = path.join(__dirname, "data.json");

const load = () => {
  try { return JSON.parse(fs.readFileSync(DB_FILE, "utf8")); }
  catch { return { items: [] }; }
};
const save = (db) => fs.writeFileSync(DB_FILE, JSON.stringify(db, null, 2));

const send = (res, code, body) => {
  res.writeHead(code, { "Content-Type": "application/json" });
  res.end(JSON.stringify(body));
};

const readBody = (req) =>
  new Promise((resolve) => {
    let raw = "";
    req.on("data", (c) => (raw += c));
    req.on("end", () => {
      try { resolve(JSON.parse(raw || "{}")); } catch { resolve({}); }
    });
  });

const server = http.createServer(async (req, res) => {
  const url = req.url.split("?")[0];

  // ---- API ----
  if (url === "/api/items" && req.method === "GET") {
    return send(res, 200, load().items);
  }

  if (url === "/api/items" && req.method === "POST") {
    const { name, expires, owner } = await readBody(req);
    if (!name || !expires || !owner) {
      return send(res, 400, { error: "Potrebni su name, expires i owner." });
    }
    const db = load();
    const item = {
      id: crypto.randomUUID(),
      name: String(name).trim(),
      expires, // "YYYY-MM-DD"
      owner,
      addedAt: new Date().toISOString(),
      eatenBy: null,
    };
    db.items.push(item);
    save(db);
    return send(res, 201, item);
  }

  // POST /api/items/:id/eat  { by: "Ana" }
  const eat = url.match(/^\/api\/items\/([\w-]+)\/eat$/);
  if (eat && req.method === "POST") {
    const { by } = await readBody(req);
    const db = load();
    const item = db.items.find((i) => i.id === eat[1]);
    if (!item) return send(res, 404, { error: "Nema te namirnice." });
    item.eatenBy = by || "nepoznato";
    item.eatenAt = new Date().toISOString();
    save(db);
    return send(res, 200, item);
  }

  // ---- Statički fajlovi (public/) ----
  const file = path.join(__dirname, "public", url === "/" ? "index.html" : url);
  if (!file.startsWith(path.join(__dirname, "public"))) {
    res.writeHead(403); return res.end();
  }
  fs.readFile(file, (err, data) => {
    if (err) { res.writeHead(404); return res.end("Nije pronađeno"); }
    const type = file.endsWith(".html") ? "text/html; charset=utf-8" : "text/plain";
    res.writeHead(200, { "Content-Type": type });
    res.end(data);
  });
});

server.listen(PORT, () => console.log(`Frižider radi na http://localhost:${PORT}`));
