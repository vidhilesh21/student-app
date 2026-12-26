<h1>Calculator</h1>
<input type="number" id="a" placeholder="First number"><br><br>
<input type="number" id="b" placeholder="Second number"><br><br>

<button onclick="calc('+')">+</button>
<button onclick="calc('-')">-</button>
<button onclick="calc('*')">x</button>
<button onclick="calc('/')">÷</button>

<h2 id="result">Result: </h2>

<script>
function calc(op) {
  let a = Number(document.getElementById('a').value);
  let b = Number(document.getElementById('b').value);
  let r = 0;
  if (op == '+') r = a + b;
  if (op == '-') r = a - b;
  if (op == '*') r = a * b;
  if (op == '/') r = a / b;
  document.getElementById('result').innerText = "Result: " + r;
}
</script>