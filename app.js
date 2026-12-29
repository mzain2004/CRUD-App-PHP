const $ = (id) => document.getElementById(id);
const shelf = $('items');
const addForm = $('add');
const feedback = $('feedback');

let items = [];
let editingId = null;

async function api(action, fields) {
  const options = fields && { method: 'POST', body: new URLSearchParams(fields) };
  let response;
  let body;
  try {
    response = await fetch(`backend.php?action=${action}`, options);
    body = await response.json();
  } catch {
    throw new Error("Can't reach the server. Check that PHP is running, then try again.");
  }
  if (!response.ok) throw new Error(body.error);
  return body;
}

function say(message, isError = false) {
  feedback.textContent = message;
  feedback.classList.toggle('error', isError);
}

function make(tag, className, text = '') {
  const element = document.createElement(tag);
  element.className = className;
  element.textContent = text;
  return element;
}

function makeButton(label, onClick, describe) {
  const button = make('button', '', label);
  button.type = 'button';
  if (describe) button.setAttribute('aria-label', describe);
  button.addEventListener('click', onClick);
  return button;
}

// Names are set as text, never as HTML, so an item can't inject markup
function renderItem(item) {
  const label = make('li', 'label');
  label.dataset.id = item.id;
  label.append(make('span', 'number', String(item.id).padStart(4, '0')));

  if (item.id === editingId) {
    label.append(renderEditor(item));
    return label;
  }

  const added = new Date(item.created_at.replace(' ', 'T'));
  const date = added.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });
  const actions = make('div', 'actions');
  actions.append(
    makeButton('Rename', () => edit(item.id), `Rename ${item.name}`),
    makeButton('Delete', () => remove(item), `Delete ${item.name}`)
  );
  label.append(make('p', 'name', item.name), make('p', 'date', `Added ${date}`), actions);
  return label;
}

function renderEditor(item) {
  const form = make('form', 'editor');
  const input = make('input', '');
  Object.assign(input, { type: 'text', maxLength: 255, value: item.name, required: true });
  input.setAttribute('aria-label', 'Item name');
  const save = make('button', '', 'Save');
  form.append(input, save, makeButton('Cancel', () => edit(null)));
  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const name = input.value.trim();
    if (!name) return say('Give the item a name.', true);
    if (await change('update', { id: item.id, name }, `Renamed to ${name}.`)) edit(null, item.id);
  });
  input.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') edit(null);
  });
  return form;
}

function render() {
  const words = $('filter').value.trim().toLowerCase();
  const shown = items.filter((item) => item.name.toLowerCase().includes(words) || item.id === editingId);
  shelf.replaceChildren(...shown.map(renderItem));
  $('count').textContent = items.length === 1 ? '1 item' : `${items.length} items`;
  $('find').hidden = items.length < 2 && !words;
  $('empty').hidden = shown.length > 0;
  $('empty').textContent = items.length
    ? `No item name contains “${words}”.`
    : 'The shelf is empty. Add the first item above.';
}

function edit(id, focusId = editingId) {
  editingId = id;
  render();
  if (id) shelf.querySelector('.editor input').select();
  else shelf.querySelector(`[data-id="${focusId}"] button`)?.focus();
}

async function load() {
  // The database may send ids as text or as numbers
  items = (await api('read')).map((item) => ({ ...item, id: Number(item.id) }));
  render();
}

// Sends a change, reloads the shelf and says how it went
async function change(action, fields, message) {
  document.body.classList.add('busy');
  try {
    await api(action, fields);
    await load();
    say(message);
    return true;
  } catch (error) {
    say(error.message, true);
    return false;
  } finally {
    document.body.classList.remove('busy');
  }
}

function remove(item) {
  $('confirm-name').textContent = item.name;
  $('confirm').returnValue = '';
  $('confirm').onclose = () => {
    if ($('confirm').returnValue === 'delete') change('delete', { id: item.id }, `Deleted ${item.name}.`);
  };
  $('confirm').showModal();
}

addForm.addEventListener('submit', async (event) => {
  event.preventDefault();
  const input = addForm.elements.name;
  const name = input.value.trim();
  if (!name) return say('Give the item a name.', true);
  if (await change('create', { name }, `Added ${name}.`)) {
    addForm.reset();
    input.focus();
  }
});

$('filter').addEventListener('input', render);

load().catch((error) => say(error.message, true));
