@props(['id', 'model', 'value' => ''])

<div class="wysiwyg" data-wysiwyg data-wysiwyg-input="{{ $id }}" wire:ignore>
    <div class="wysiwyg-toolbar" role="toolbar" aria-label="Format teks" data-wysiwyg-toolbar>
        <button type="button" data-command="bold" aria-label="Bold" title="Bold">B</button>
        <button type="button" data-command="italic" aria-label="Italic" title="Italic"><em>I</em></button>
        <button type="button" data-command="heading2" aria-label="Heading 2" title="Heading 2">H2</button>
        <button type="button" data-command="heading3" aria-label="Heading 3" title="Heading 3">H3</button>
        <button type="button" data-command="bulletList" aria-label="Daftar bullet" title="Daftar bullet">• List</button>
        <button type="button" data-command="orderedList" aria-label="Daftar bernomor" title="Daftar bernomor">1. List</button>
        <button type="button" data-command="blockquote" aria-label="Kutipan" title="Kutipan">Quote</button>
        <button type="button" data-command="link" aria-label="Tautan" title="Tautan">Link</button>
        <span class="mx-1 h-4 w-px bg-ink/10" aria-hidden="true"></span>
        <button type="button" data-command="undo" aria-label="Batal" title="Batal">Undo</button>
        <button type="button" data-command="redo" aria-label="Ulangi" title="Ulangi">Redo</button>
    </div>
    <div class="wysiwyg-editor" data-wysiwyg-editor></div>
</div>
<textarea id="{{ $id }}" wire:model="{{ $model }}" hidden data-wysiwyg-source>{{ $value }}</textarea>
