@foreach ($data as $k => $v)
  @php $titulo = is_string($k) ? ucfirst(str_replace('_', ' ', $k)) : null; @endphp
  @if (is_array($v))
    @if ($titulo)<h6 class="mt-3">{{ $titulo }}</h6>@endif
    @if (array_is_list($v) && collect($v)->every(fn($x) => !is_array($x)))
      <ul>@foreach ($v as $i)<li>{{ $i }}</li>@endforeach</ul>
    @else
      <div class="ms-3 border-start ps-3">@include('documentos._resultado', ['data' => $v])</div>
    @endif
  @else
    <p class="mb-1">@if ($titulo)<strong>{{ $titulo }}:</strong> @endif{{ is_bool($v) ? ($v ? 'Sí' : 'No') : $v }}</p>
  @endif
@endforeach
