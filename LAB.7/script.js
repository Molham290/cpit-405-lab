// Giphy demo key from the course slides
const API_URL = "https://api.giphy.com/v1/gifs/search";
const API_KEY = "YTYYEE7UoFraVgtjAE8BHkmihtLQ09DM";

let btnXHR = document.getElementById("xhrSearch");
let btnFetch = document.getElementById("fetchSearch");
let btnFetchAsyncAwait = document.getElementById("fetchAsyncAwaitSearch");
let searchText = document.querySelector('header input[type="text"]');
let limitSelect = document.getElementById("limit");
let searchResults = document.getElementById("searchResults");
let statusText = document.getElementById("status");

// builds the full request URL, encodeURIComponent handles spaces and Arabic words
function buildURL(keyword) {
  return API_URL + "?api_key=" + API_KEY +
    "&q=" + encodeURIComponent(keyword) +
    "&limit=" + limitSelect.value +
    "&rating=g";
}

// shared by all three methods: creates a card for every GIF in the JSON response
function displayResults(gifs, method, startTime) {
  searchResults.innerHTML = "";
  const seconds = ((performance.now() - startTime) / 1000).toFixed(2);

  if (gifs.length === 0) {
    statusText.textContent = "No GIFs found for \"" + searchText.value + "\" (" + method + ").";
    return;
  }

  statusText.textContent = gifs.length + " results using " + method + " in " + seconds + "s";

  gifs.forEach(function (gif) {
    const card = document.createElement("div");
    card.className = "card";

    const link = document.createElement("a");
    link.href = gif.url;
    link.target = "_blank";

    const img = document.createElement("img");
    img.src = gif.images.fixed_height.url;
    img.alt = gif.title;
    img.loading = "lazy";

    const title = document.createElement("p");
    title.textContent = gif.title || "Untitled";

    link.appendChild(img);
    card.appendChild(link);
    card.appendChild(title);
    searchResults.appendChild(card);
  });
}

function showError(method, message) {
  searchResults.innerHTML = "";
  statusText.textContent = method + " failed: " + message;
  statusText.classList.add("error");
}

// clears old results and returns the keyword, or null if the box is empty
function startSearch(method) {
  const keyword = searchText.value.trim();
  searchResults.innerHTML = "";
  statusText.classList.remove("error");

  if (!keyword) {
    statusText.textContent = "Please type something to search for.";
    statusText.classList.add("error");
    return null;
  }
  statusText.textContent = "Loading with " + method + "...";
  return keyword;
}

// ---------- 1) XMLHttpRequest ----------
function fetchGiphyAPI_UsingXHR(keyword) {
  const startTime = performance.now();
  const xhr = new XMLHttpRequest();

  xhr.onreadystatechange = function () {
    if (xhr.readyState != 4) return; // wait until the request is DONE

    if (xhr.status === 200) {
      const json = JSON.parse(xhr.responseText);
      displayResults(json.data, "XMLHttpRequest", startTime);
    } else {
      showError("XMLHttpRequest", "status " + xhr.status);
    }
  };

  xhr.open("GET", buildURL(keyword), true);
  xhr.send();
}

// ---------- 2) fetch with promises ----------
function fetchGiphyAPI_UsingFetch(keyword) {
  const startTime = performance.now();

  fetch(buildURL(keyword))
    .then(function (response) {
      if (!response.ok) {
        throw new Error("status " + response.status);
      }
      return response.json();
    })
    .then(function (json) {
      displayResults(json.data, "fetch (promises)", startTime);
    })
    .catch(function (error) {
      showError("fetch", error.message);
    });
}

// ---------- 3) fetch with async/await ----------
async function fetchGiphyAPI_UsingFetchAsyncAwait(keyword) {
  const startTime = performance.now();

  const response = await fetch(buildURL(keyword));
  if (!response.ok) {
    throw new Error("status " + response.status);
  }
  const json = await response.json();
  displayResults(json.data, "fetch (async/await)", startTime);
}

// ---------- button events ----------
btnXHR.addEventListener("click", function () {
  const keyword = startSearch("XMLHttpRequest");
  if (keyword) fetchGiphyAPI_UsingXHR(keyword);
});

btnFetch.addEventListener("click", function () {
  const keyword = startSearch("fetch");
  if (keyword) fetchGiphyAPI_UsingFetch(keyword);
});

btnFetchAsyncAwait.addEventListener("click", function () {
  const keyword = startSearch("async/await");
  if (keyword) {
    fetchGiphyAPI_UsingFetchAsyncAwait(keyword).catch(function (error) {
      showError("async/await", error.message);
    });
  }
});

// pressing Enter in the search box uses the async/await version
searchText.addEventListener("keydown", function (event) {
  if (event.key === "Enter") {
    btnFetchAsyncAwait.click();
  }
});
