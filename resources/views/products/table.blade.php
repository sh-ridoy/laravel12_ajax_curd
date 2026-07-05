@forelse ($products as $product)
    <tr>
        <td>{{ $product->id }}</td>
        <td>{{ $product->name }}</td>
        <td>{{ number_format($product->price, 2) }}</td>
        <td>{{ $product->description }}</td>
        <td>
            <button type="button" class="btn btn-primary btn-sm btn-edit" data-id="{{ $product->id }}">
                <i class="bi bi-pencil-square"></i> Edit
            </button>
            <button type="button" class="btn btn-danger btn-sm btn-delete" data-id="{{ $product->id }}">
                <i class="bi bi-trash-fill"></i> Delete
            </button>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="5" class="text-center">No products found.</td>
    </tr>
@endforelse
