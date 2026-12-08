<x-layouts.dashboard title="Nova publicação — FANORA" :active="'posts'">

    <div class="mb-6">
        <x-page-title>Nova publicação</x-page-title>
        <p class="mt-1 text-sm text-brand-muted">Compartilhe texto, imagens ou vídeos. O conteúdo exclusivo só aparece para seus assinantes.</p>
    </div>

    <form method="POST" action="{{ route('creator.posts.store') }}" enctype="multipart/form-data" class="card p-6">
        @csrf

        <x-textarea name="body" rows="6" label="Texto da publicação" hint="Conte algo às pessoas." required />

        <x-select
            name="visibility"
            label="Visibilidade"
            :options="[
                ['value' => 'public', 'label' => 'Público — visível para todos'],
                ['value' => 'subscribers_only', 'label' => 'Exclusivo — só assinantes'],
            ]"
            placeholder="Selecionar visibilidade"
            required
        />

        <x-input name="media" type="file" label="Mídia (imagens ou vídeos)" hint="PNG/JPG/WEBP até 10 MB, MP4/WebM/MOV até 256 MB." multiple />

        <x-alert type="warning">
            Importante! Os vídeos não são convertidos na MVP; use imagens ou GIFs para pré-visualização.
        </x-alert>

        <div class="mt-6 flex items-center gap-3">
            <x-button type="submit" variant="primary">Publicar</x-button>
            <a href="{{ route('creator.posts.index') }}" class="btn btn-ghost btn-sm">Cancelar</a>
        </div>
    </form>
</x-layouts.dashboard>