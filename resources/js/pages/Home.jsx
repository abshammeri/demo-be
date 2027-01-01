import { Head, useForm } from '@inertiajs/react';

const accent = 'text-purple-700';

export default function Home({ info, notes }) {
    const form = useForm({ body: '', file: null });

    const submit = (e) => {
        e.preventDefault();
        form.post('/notes', { onSuccess: () => { form.reset(); e.target.reset(); } });
    };

    return (
        <main className="mx-auto my-12 max-w-xl px-4">
            <Head title="demo-be" />
            <h1 className={`mb-6 text-3xl font-bold ${accent}`}>demo-be</h1>

            <section className="mb-4 rounded-lg bg-white p-5">
                <dl className="grid grid-cols-[8rem_1fr] gap-1">
                    <dt>Version</dt><dd>{info.version}</dd>
                    <dt>Commit</dt><dd>{info.commit}</dd>
                    <dt>Database</dt><dd>{info.database}</dd>
                    <dt>File storage</dt><dd>{info.storage}</dd>
                    <dt>Notes saved</dt><dd>{info.notes}</dd>
                </dl>
            </section>

            <section className="rounded-lg bg-white p-5">
                <form onSubmit={submit} className="flex flex-wrap gap-2">
                    <input
                        aria-label="Note"
                        className="min-w-0 flex-1 rounded border border-gray-300 px-3 py-2"
                        placeholder="Write a note to test the database"
                        value={form.data.body}
                        onChange={(e) => form.setData('body', e.target.value)}
                    />
                    <input
                        type="file"
                        aria-label="File"
                        className="w-full text-sm"
                        onChange={(e) => form.setData('file', e.target.files[0] ?? null)}
                    />
                    <button className="rounded bg-gray-800 px-4 py-2 text-white" disabled={form.processing}>
                        Save
                    </button>
                </form>
                {form.errors.body && <p className="mt-2 text-red-700">{form.errors.body}</p>}
                {form.errors.file && <p className="mt-2 text-red-700">{form.errors.file}</p>}
                <ul className="mt-4 space-y-1">
                    {notes.map((note) => (
                        <li key={note.id}>
                            {note.body}
                            {note.file_name && (
                                <a className="ml-2 underline" href={`/notes/${note.id}/file`}>{note.file_name}</a>
                            )}
                        </li>
                    ))}
                </ul>
            </section>
        </main>
    );
}
