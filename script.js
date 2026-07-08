(function () {
  "use strict";

  const DOUBLE_PLACEHOLDER = /\{\{\s*([^{}]+?)\s*\}\}/g;
  const TRIPLE_PLACEHOLDER = /\{\{\{\s*([^{}]+?)\s*\}\}\}/g;

  function toPath(path) {
    return path
      .replace(/\[(\d+)\]/g, ".$1")
      .split(".")
      .map((part) => part.trim())
      .filter(Boolean);
  }

  function getValue(data, path) {
    return toPath(path).reduce((current, key) => {
      if (current === undefined || current === null) return undefined;
      return current[key];
    }, data);
  }

  function replaceText(template, data) {
    return template.replace(DOUBLE_PLACEHOLDER, (match, path) => {
      const value = getValue(data, path);
      return value === undefined || value === null ? match : String(value);
    });
  }

  function replaceHtml(template, data) {
    return template.replace(TRIPLE_PLACEHOLDER, (match, path) => {
      const value = getValue(data, path);
      return value === undefined || value === null ? match : String(value);
    });
  }

  function renderAttributes(root, data) {
    root.querySelectorAll("*").forEach((element) => {
      Array.from(element.attributes).forEach((attr) => {
        DOUBLE_PLACEHOLDER.lastIndex = 0;
        if (DOUBLE_PLACEHOLDER.test(attr.value)) {
          element.setAttribute(attr.name, replaceText(attr.value, data));
        }
        DOUBLE_PLACEHOLDER.lastIndex = 0;
      });
    });
  }

  function renderTextNodes(root, data) {
    const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
      acceptNode(node) {
        const parent = node.parentElement;
        if (!parent) return NodeFilter.FILTER_REJECT;
        const tagName = parent.tagName.toLowerCase();
        if (tagName === "script" || tagName === "style") return NodeFilter.FILTER_REJECT;
        DOUBLE_PLACEHOLDER.lastIndex = 0;
        TRIPLE_PLACEHOLDER.lastIndex = 0;
        const hasPlaceholder =
          DOUBLE_PLACEHOLDER.test(node.nodeValue) || TRIPLE_PLACEHOLDER.test(node.nodeValue);
        DOUBLE_PLACEHOLDER.lastIndex = 0;
        TRIPLE_PLACEHOLDER.lastIndex = 0;
        return hasPlaceholder ? NodeFilter.FILTER_ACCEPT : NodeFilter.FILTER_REJECT;
      },
    });

    const nodes = [];
    while (walker.nextNode()) nodes.push(walker.currentNode);

    nodes.forEach((node) => {
      DOUBLE_PLACEHOLDER.lastIndex = 0;
      TRIPLE_PLACEHOLDER.lastIndex = 0;

      if (TRIPLE_PLACEHOLDER.test(node.nodeValue)) {
        TRIPLE_PLACEHOLDER.lastIndex = 0;
        const wrapper = document.createElement("span");
        wrapper.innerHTML = replaceHtml(node.nodeValue, data);
        node.replaceWith(...wrapper.childNodes);
        return;
      }

      node.nodeValue = replaceText(node.nodeValue, data);
    });
  }

  async function loadJson() {
    const script = document.currentScript || document.querySelector("script[data-json]");
    const jsonPath = script && script.dataset.json ? script.dataset.json : "content.json";
    const response = await fetch(jsonPath, { cache: "no-cache" });
    if (!response.ok) throw new Error("Unable to load content JSON: " + jsonPath);
    return response.json();
  }

  function initNavigation() {
    const toggleBtn = document.getElementById("hamburgerToggle");
    const navMenu = document.getElementById("navMenu");
    if (!toggleBtn || !navMenu) return;

    toggleBtn.addEventListener("click", (event) => {
      event.stopPropagation();
      toggleBtn.classList.toggle("open");
      navMenu.classList.toggle("mobile-open");
    });

    document.addEventListener("click", (event) => {
      if (!navMenu.contains(event.target) && !toggleBtn.contains(event.target)) {
        toggleBtn.classList.remove("open");
        navMenu.classList.remove("mobile-open");
      }
    });
  }

  async function init() {
    try {
      const data = await loadJson();
      renderAttributes(document.documentElement, data);
      renderTextNodes(document.documentElement, data);
      initNavigation();
      document.dispatchEvent(new CustomEvent("jsonContentRendered", { detail: { data } }));
    } catch (error) {
      console.error(error);
    }
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
