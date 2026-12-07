// ---------- cookie helpers (same idea as the cookie slides) ----------

const COOKIE_DAYS = 30;

function setCookie(name, value) {
  // encodeURIComponent so commas, semicolons and Arabic text don't break the cookie string
  document.cookie = name + "=" + encodeURIComponent(value) +
    "; max-age=" + COOKIE_DAYS * 24 * 60 * 60 + "; path=/";
}

function getCookie(name) {
  const cookies = document.cookie.split("; ");
  for (let i = 0; i < cookies.length; i++) {
    const [key, value] = cookies[i].split("=");
    if (key === name) {
      return decodeURIComponent(value);
    }
  }
  return null;
}

function deleteCookie(name) {
  // setting the expiry date in the past removes the cookie
  document.cookie = name + "=; expires=" + new Date(2000, 0, 1).toUTCString() + "; path=/";
}

// ---------- page elements ----------

const likeBtn = document.getElementById("likeBtn");
const dislikeBtn = document.getElementById("dislikeBtn");
const likeCount = document.getElementById("likeCount");
const dislikeCount = document.getElementById("dislikeCount");
const voteMessage = document.getElementById("voteMessage");
const commentForm = document.getElementById("commentForm");
const commentList = document.getElementById("commentList");
const commentCount = document.getElementById("commentCount");
const noComments = document.getElementById("noComments");

// ---------- load saved data ----------

let likes = parseInt(getCookie("likes")) || 0;
let dislikes = parseInt(getCookie("dislikes")) || 0;
let myVote = getCookie("vote"); // "like", "dislike" or null
let comments = JSON.parse(getCookie("comments") || "[]");

// ---------- votes ----------

function showVotes() {
  likeCount.textContent = likes;
  dislikeCount.textContent = dislikes;

  likeBtn.classList.toggle("chosen", myVote === "like");
  dislikeBtn.classList.toggle("chosen", myVote === "dislike");

  if (myVote === null) {
    voteMessage.textContent = "What do you think? Vote once, you can change your mind later.";
  } else {
    voteMessage.textContent = "You voted " + myVote + ". Click the other button to change your vote.";
  }
}

function vote(choice) {
  if (myVote === choice) {
    voteMessage.textContent = "You already voted " + choice + "!";
    return;
  }

  // switching vote: take back the old one first
  if (myVote === "like") likes--;
  if (myVote === "dislike") dislikes--;

  if (choice === "like") likes++;
  else dislikes++;

  myVote = choice;
  setCookie("likes", likes);
  setCookie("dislikes", dislikes);
  setCookie("vote", myVote);
  showVotes();
}

likeBtn.addEventListener("click", function () {
  vote("like");
});

dislikeBtn.addEventListener("click", function () {
  vote("dislike");
});

// ---------- comments ----------

function createCommentItem(comment, index) {
  const li = document.createElement("li");

  const top = document.createElement("div");
  top.className = "comment-top";

  const name = document.createElement("strong");
  name.textContent = comment.name; // textContent, so typed HTML is shown as plain text

  const date = document.createElement("span");
  date.className = "date";
  date.textContent = comment.date;

  const deleteBtn = document.createElement("button");
  deleteBtn.className = "delete-btn";
  deleteBtn.textContent = "Delete";
  deleteBtn.addEventListener("click", function () {
    comments.splice(index, 1);
    setCookie("comments", JSON.stringify(comments));
    showComments();
  });

  const text = document.createElement("p");
  text.textContent = comment.text;

  top.appendChild(name);
  top.appendChild(date);
  top.appendChild(deleteBtn);
  li.appendChild(top);
  li.appendChild(text);
  return li;
}

function showComments() {
  commentList.innerHTML = "";
  // newest comment on top
  for (let i = comments.length - 1; i >= 0; i--) {
    commentList.appendChild(createCommentItem(comments[i], i));
  }
  commentCount.textContent = comments.length;
  noComments.classList.toggle("hidden", comments.length > 0);
}

commentForm.addEventListener("submit", function (event) {
  event.preventDefault();

  const name = document.getElementById("commenterName").value.trim();
  const text = document.getElementById("commentText").value.trim();
  if (name === "" || text === "") {
    alert("Please write your name and a comment.");
    return;
  }

  const newComment = {
    name: name,
    text: text,
    date: new Date().toLocaleString()
  };

  // a cookie can only hold about 4KB, so check before saving
  const saved = encodeURIComponent(JSON.stringify([...comments, newComment]));
  if (saved.length > 3800) {
    alert("The cookie is full. Delete some old comments first.");
    return;
  }

  comments.push(newComment);
  setCookie("comments", JSON.stringify(comments));
  showComments();
  commentForm.reset();
});

// ---------- reset ----------

document.getElementById("resetBtn").addEventListener("click", function () {
  if (!confirm("Delete your vote and all comments?")) {
    return;
  }
  ["likes", "dislikes", "vote", "comments"].forEach(deleteCookie);
  likes = 0;
  dislikes = 0;
  myVote = null;
  comments = [];
  showVotes();
  showComments();
});

// first load
showVotes();
showComments();
