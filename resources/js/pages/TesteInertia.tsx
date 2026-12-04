import { Head, usePage } from '@inertiajs/react';
import { useState } from 'react';
import type { PageProps } from '@/types';

interface Props {
    mensagem: string;
}

export default function TesteInertia({ mensagem }: Props) {
    const { auth } = usePage<PageProps>().props;
    const [contador, setContador] = useState(0);

    return (
        <>
            <Head title="Teste Inertia" />
            <div className="min-h-screen flex flex-col items-center justify-center gap-4 bg-gray-100 p-6">
                <h1 className="text-2xl font-bold text-indigo-700">{mensagem}</h1>
                <p className="text-gray-700">
                    Usuário logado: {auth.user ? auth.user.name : 'Visitante'}
                </p>
                <button
                    onClick={() => setContador((c) => c + 1)}
                    className="rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700"
                >
                    Cliques: {contador}
                </button>
            </div>
        </>
    );
}