@props(['paginator' => null, 'class' => ''])

@if($paginator && $paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="mt-10 flex justify-center {{ $class }}">
        {{ $paginator->onEachSide(1)->links() }}
    </nav>
@endif
