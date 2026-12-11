import re
from bs4 import BeautifulSoup

with open(r"C:\Users\MSI\.gemini\antigravity\brain\ec62c392-fc63-4ca6-9081-2c70c162d68e\.system_generated\steps\414\content.md", "r", encoding="utf-8") as f:
    html = f.read()

soup = BeautifulSoup(html, 'html.parser')
for p in soup.find_all(['p', 'h1', 'h2', 'h3', 'table', 'iframe', 'a']):
    text = p.get_text().strip()
    if text:
        # replace multiple spaces/newlines
        text = re.sub(r'\s+', ' ', text)
        print(f"[{p.name}] {text[:150]}")
