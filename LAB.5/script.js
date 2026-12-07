// player data as a JSON string, parsed the same way we did in the JSON part of the slides
const playersJSON = `[
  {"name": "Luka Doncic", "team": "DAL", "position": "PG", "points": 33.9, "rebounds": 9.2, "assists": 9.8},
  {"name": "Joel Embiid", "team": "PHI", "position": "C", "points": 34.7, "rebounds": 11.0, "assists": 5.6},
  {"name": "Giannis Antetokounmpo", "team": "MIL", "position": "PF", "points": 30.4, "rebounds": 11.5, "assists": 6.5},
  {"name": "Shai Gilgeous-Alexander", "team": "OKC", "position": "PG", "points": 30.1, "rebounds": 5.5, "assists": 6.2},
  {"name": "Jalen Brunson", "team": "NYK", "position": "PG", "points": 28.7, "rebounds": 3.6, "assists": 6.7},
  {"name": "Kevin Durant", "team": "PHX", "position": "PF", "points": 27.1, "rebounds": 6.6, "assists": 5.0},
  {"name": "Jayson Tatum", "team": "BOS", "position": "SF", "points": 26.9, "rebounds": 8.1, "assists": 4.9},
  {"name": "Nikola Jokic", "team": "DEN", "position": "C", "points": 26.4, "rebounds": 12.4, "assists": 9.0},
  {"name": "Stephen Curry", "team": "GSW", "position": "PG", "points": 26.4, "rebounds": 4.5, "assists": 5.1},
  {"name": "Anthony Edwards", "team": "MIN", "position": "SG", "points": 25.9, "rebounds": 5.4, "assists": 5.1},
  {"name": "LeBron James", "team": "LAL", "position": "SF", "points": 25.7, "rebounds": 7.3, "assists": 8.3},
  {"name": "Victor Wembanyama", "team": "SAS", "position": "C", "points": 21.4, "rebounds": 10.6, "assists": 3.9}
]`;

let players = JSON.parse(playersJSON);
let sortKey = "points";
let sortAscending = false;

const tableBody = document.getElementById("playersBody");
const searchBox = document.getElementById("searchBox");
const positionFilter = document.getElementById("positionFilter");
const teamFilter = document.getElementById("teamFilter");
const noResults = document.getElementById("noResults");
const playerCard = document.getElementById("playerCard");
const summary = document.getElementById("summary");
const addForm = document.getElementById("addForm");
const headers = document.querySelectorAll("th[data-key]");

// fills the team dropdown with the teams that exist in the data (no duplicates)
function fillTeamFilter() {
  const selected = teamFilter.value;
  const teams = [...new Set(players.map(p => p.team))].sort();

  teamFilter.innerHTML = '<option value="all">All teams</option>';
  teams.forEach(team => {
    const option = document.createElement("option");
    option.value = team;
    option.textContent = team;
    teamFilter.appendChild(option);
  });
  // keep the old choice if that team still exists
  teamFilter.value = teams.includes(selected) ? selected : "all";
}

// returns the players that match the search box and both dropdowns
function getFilteredPlayers() {
  const text = searchBox.value.trim().toLowerCase();
  const position = positionFilter.value;
  const team = teamFilter.value;

  return players.filter(p =>
    p.name.toLowerCase().includes(text) &&
    (position === "all" || p.position === position) &&
    (team === "all" || p.team === team)
  );
}

function sortPlayers(list) {
  return list.sort((a, b) => {
    let result;
    if (typeof a[sortKey] === "string") {
      result = a[sortKey].localeCompare(b[sortKey]);
    } else {
      result = a[sortKey] - b[sortKey];
    }
    return sortAscending ? result : -result;
  });
}

// builds every row with createElement instead of innerHTML,
// so a name typed in the form can't inject HTML into the page
function renderTable() {
  const list = sortPlayers(getFilteredPlayers());
  tableBody.innerHTML = "";

  list.forEach(player => {
    const row = document.createElement("tr");

    ["name", "team", "position", "points", "rebounds", "assists"].forEach(key => {
      const cell = document.createElement("td");
      cell.textContent = typeof player[key] === "number" ? player[key].toFixed(1) : player[key];
      row.appendChild(cell);
    });

    const deleteCell = document.createElement("td");
    const deleteBtn = document.createElement("button");
    deleteBtn.textContent = "✕";
    deleteBtn.className = "delete-btn";
    deleteBtn.title = "Remove " + player.name;
    deleteBtn.addEventListener("click", function (event) {
      event.stopPropagation(); // don't open the player card when deleting
      removePlayer(player);
    });
    deleteCell.appendChild(deleteBtn);
    row.appendChild(deleteCell);

    row.addEventListener("click", function () {
      document.querySelectorAll("#playersBody tr").forEach(r => r.classList.remove("selected"));
      row.classList.add("selected");
      showPlayerCard(player);
    });

    tableBody.appendChild(row);
  });

  noResults.classList.toggle("hidden", list.length > 0);
  updateHeaders();
  renderSummary(list);
}

// arrow on the column that is currently sorted
function updateHeaders() {
  headers.forEach(th => {
    const label = th.textContent.replace(/ [▲▼]$/, "");
    th.textContent = th.dataset.key === sortKey ? label + (sortAscending ? " ▲" : " ▼") : label;
  });
}

function renderSummary(list) {
  summary.innerHTML = "";

  let avgPoints = 0;
  let topScorer = "-";
  let topAssists = "-";

  if (list.length > 0) {
    const totalPoints = list.reduce((sum, p) => sum + p.points, 0);
    avgPoints = (totalPoints / list.length).toFixed(1);
    topScorer = list.reduce((best, p) => (p.points > best.points ? p : best)).name;
    topAssists = list.reduce((best, p) => (p.assists > best.assists ? p : best)).name;
  }

  const cards = [
    ["Players shown", list.length],
    ["Average PTS", avgPoints],
    ["Top scorer", topScorer],
    ["Top passer", topAssists]
  ];

  cards.forEach(([title, value]) => {
    const card = document.createElement("div");
    card.className = "card";
    const h4 = document.createElement("h4");
    h4.textContent = title;
    const p = document.createElement("p");
    p.textContent = value;
    card.appendChild(h4);
    card.appendChild(p);
    summary.appendChild(card);
  });
}

// player card with a bar for each stat
function showPlayerCard(player) {
  playerCard.innerHTML = "";

  const name = document.createElement("h2");
  name.textContent = player.name;
  const info = document.createElement("p");
  info.textContent = player.team + " · " + player.position;
  playerCard.appendChild(name);
  playerCard.appendChild(info);

  // max values just for scaling the bars
  const stats = [
    ["Points", player.points, 40],
    ["Rebounds", player.rebounds, 15],
    ["Assists", player.assists, 12]
  ];

  stats.forEach(([label, value, max]) => {
    const row = document.createElement("div");
    row.className = "stat";

    const text = document.createElement("span");
    text.textContent = label + ": " + value.toFixed(1);

    const bar = document.createElement("div");
    bar.className = "bar";
    const fill = document.createElement("div");
    fill.className = "fill";
    fill.style.width = Math.min(value / max * 100, 100) + "%";

    bar.appendChild(fill);
    row.appendChild(text);
    row.appendChild(bar);
    playerCard.appendChild(row);
  });
}

function removePlayer(player) {
  if (!confirm("Remove " + player.name + " from the table?")) {
    return;
  }
  players = players.filter(p => p !== player);
  playerCard.innerHTML = '<p class="hint">Select a player from the table.</p>';
  fillTeamFilter();
  renderTable();
}

// ---------- events ----------

searchBox.addEventListener("input", renderTable);

// Esc clears the search box
searchBox.addEventListener("keydown", function (event) {
  if (event.key === "Escape") {
    searchBox.value = "";
    renderTable();
  }
});

positionFilter.addEventListener("change", renderTable);
teamFilter.addEventListener("change", renderTable);

// clicking the same header again flips the order
headers.forEach(th => {
  th.addEventListener("click", function () {
    const key = th.dataset.key;
    if (sortKey === key) {
      sortAscending = !sortAscending;
    } else {
      sortKey = key;
      sortAscending = key === "name" || key === "team" || key === "position";
    }
    renderTable();
  });
});

addForm.addEventListener("submit", function (event) {
  event.preventDefault(); // stay on the page

  const newPlayer = {
    name: document.getElementById("newName").value.trim(),
    team: document.getElementById("newTeam").value.trim().toUpperCase(),
    position: document.getElementById("newPosition").value,
    points: parseFloat(document.getElementById("newPoints").value),
    rebounds: parseFloat(document.getElementById("newRebounds").value),
    assists: parseFloat(document.getElementById("newAssists").value)
  };

  if (newPlayer.name === "" || newPlayer.team === "") {
    alert("Please enter the player name and team.");
    return;
  }

  players.push(newPlayer);
  addForm.reset();
  fillTeamFilter();
  renderTable();
  showPlayerCard(newPlayer);
});

document.getElementById("themeBtn").addEventListener("click", function () {
  document.body.classList.toggle("dark");
  this.textContent = document.body.classList.contains("dark") ? "Light mode" : "Dark mode";
});

// first render
fillTeamFilter();
renderTable();
