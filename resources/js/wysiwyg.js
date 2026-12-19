import { Editor } from '@tiptap/core';
import { Markdown } from '@tiptap/markdown';
import StarterKit from '@tiptap/starter-kit';

const commands = {
    bold: (editor) => editor.chain().focus().toggleBold().run(),
    italic: (editor) => editor.chain().focus().toggleItalic().run(),
    heading2: (editor) => editor.chain().focus().toggleHeading({ level: 2 }).run(),
    heading3: (editor) => editor.chain().focus().toggleHeading({ level: 3 }).run(),
    bulletList: (editor) => editor.chain().focus().toggleBulletList().run(),
    orderedList: (editor) => editor.chain().focus().toggleOrderedList().run(),
    blockquote: (editor) => editor.chain().focus().toggleBlockquote().run(),
    undo: (editor) => editor.chain().focus().undo().run(),
    redo: (editor) => editor.chain().focus().redo().run(),
    link: (editor) => {
        const previousUrl = editor.getAttributes('link').href ?? '';
        const url = window.prompt('URL', previousUrl);

        if (url === null) {
            return false;
        }

        if (url.trim() === '') {
            return editor.chain().focus().extendMarkRange('link').unsetLink().run();
        }

        return editor.chain().focus().extendMarkRange('link').setLink({ href: url.trim() }).run();
    },
};

const activeStates = {
    bold: (editor) => editor.isActive('bold'),
    italic: (editor) => editor.isActive('italic'),
    heading2: (editor) => editor.isActive('heading', { level: 2 }),
    heading3: (editor) => editor.isActive('heading', { level: 3 }),
    bulletList: (editor) => editor.isActive('bulletList'),
    orderedList: (editor) => editor.isActive('orderedList'),
    blockquote: (editor) => editor.isActive('blockquote'),
    link: (editor) => editor.isActive('link'),
};

export function initWysiwyg() {
    document.querySelectorAll('[data-wysiwyg]').forEach((wrapper) => {
        if (wrapper.dataset.wysiwygReady === 'true') {
            return;
        }

        const source = document.getElementById(wrapper.dataset.wysiwygInput);

        if (!source) {
            return;
        }

        wrapper.dataset.wysiwygReady = 'true';

        const editorElement = wrapper.querySelector('[data-wysiwyg-editor]');
        const toolbar = wrapper.querySelector('[data-wysiwyg-toolbar]');
        const buttons = new Map();

        const refreshToolbar = ({ editor }) => {
            buttons.forEach((button, command) => {
                if (activeStates[command]) {
                    button.dataset.active = activeStates[command](editor) ? 'true' : 'false';
                }
            });
        };

        const editor = new Editor({
            element: editorElement,
            extensions: [StarterKit, Markdown],
            content: source.value || '',
            contentType: 'markdown',
            editorProps: {
                attributes: {
                    class: 'wysiwyg-content article-body',
                },
            },
            onUpdate: ({ editor: currentEditor }) => {
                source.value = currentEditor.getMarkdown();
                source.dispatchEvent(new Event('input', { bubbles: true }));
            },
            onCreate: refreshToolbar,
            onTransaction: refreshToolbar,
            onSelectionUpdate: refreshToolbar,
        });

        toolbar.querySelectorAll('[data-command]').forEach((button) => {
            const command = button.dataset.command;

            if (!commands[command]) {
                return;
            }

            buttons.set(command, button);
            button.addEventListener('click', () => {
                commands[command](editor);
            });
        });

        refreshToolbar({ editor });
    });
}
