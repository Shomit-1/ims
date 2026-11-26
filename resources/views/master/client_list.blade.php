@extends('layouts.app')

@section('content')
<div class="page-body">
   <div class="container-fluid">

      <!-- Header -->
      <div class="head_cap mb-3">
         <div class="row align-items-center">
            <div class="col-md-6">
               <h5 class="f-20 head_caption">
                  <img src="{{ asset('images/icon/car.png') }}"> Client Master
               </h5>
            </div>
            <div class="col-md-6 text-end">
               <span class="srch_spn" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Filter">
                  <i class="fa fa-search"></i>
               </span>
               &nbsp;&nbsp;|&nbsp;&nbsp;
               <a class="btn btn-info p-1 px-2" href="{{ route('client.add') }}">
                  <i class="fa fa-plus"></i> Add New
               </a>
            </div>
         </div>
      </div>

      <!-- Card -->
      <div class="card">
         <div class="card-body p-3 pt-3 pb-0">
            <!-- Table -->
            <div class="table-responsive">
               <table class="table table-sm">
                  <thead>
                     <tr>
                        <th>Sl. No.</th>
                        <th>Client Name</th>
                        <th>Contact No.</th>
                        <th>GST No.</th>
                        <th>Action</th>
                     </tr>
                  </thead>
                  <tbody>
                     @foreach ($clients as $list)
                        <tr>
                           <td>{{ ($clients->currentPage() - 1) * $clients->perPage() + $loop->iteration }}.</td>
                           <td>{{ $list->name }}</td>
                           <td>{{ $list->contact_no }}</td>
                           <td>{{ $list->gst_no }}</td>
                           <td>
                              <a href="{{route('client.edit',$list->id)}}" class="btn btn-primary btn-xxs shadow py-1 px-2">
                                 <i class="fa fa-pencil"></i> Edit
                              </a>
                           </td>
                        </tr>
                     @endforeach
                  </tbody>
               </table>
            </div>
         </div>

         <!-- Pagination -->
         <div class="card-footer py-2 text-center">
            {{ $clients->links('pagination::bootstrap-5') }}
         </div>
      </div>
   </div>
</div>

<!-- Right Filter Panel -->
<form method="GET" action="{{ route('client.list') }}" autocomplete="off">
<div class="right_panel">
   <div class="pc-item pc-caption d-flex justify-content-between align-items-center px-4 pt-3">
      <h6>Filter</h6>
      <i class="fa fa-times close_right_panel"></i>
   </div>
   <hr class="menu_hr">
   <div class="filter_scroll px-4">
      <div class="mb-2 position-relative">
         <label class="col-form-label pb-0">Client Name</label>
         <input id="clientNameSearch" type="text" class="form-control" name="name" value="{{ request('name') }}" autocomplete="off">
         <div id="clientNameSuggestions" class="autocomplete-suggestions d-none"></div>
         {{-- <select id="clientIds" style="width: 200px;" class="form-control">
            <option value="apple">Apple</option>
            <option value="banana">Banana</option>
            <option value="cherry">Cherry</option>
            <option value="date">Date</option>
          </select> --}}
      </div>
      <div class="mb-2">
         <label class="col-form-label pb-0">Contact No.</label>
         <input type="text" class="form-control" name="contact_no" value="{{ request('contact_no') }}">
      </div>
      <div class="mb-2">
         <label class="col-form-label pb-0">GST No.</label>
         <input type="text" class="form-control" name="gst_no" value="{{ request('gst_no') }}">
      </div>
   </div>
   <div class="bottom_search px-4 py-3 d-flex gap-2">
      <button type="submit" class="btn btn-primary tx-12 py-2"><i class="fa fa-search"></i> Search</button>
      <a href="{{ route('client.list') }}" class="btn btn-secondary tx-12 py-2">
         <i class="fa fa-sync"></i> Reset
      </a>
   </div>
</div>
</form>
@endsection
@push('scripts')
<style>
.autocomplete-suggestions {
    position: absolute;
    z-index: 1050;
    top: 100%;
    left: 0;
    right: 0;
    max-height: 260px;
    overflow-y: auto;
    border: 1px solid #ced4da;
    border-top: none;
    background: #fff;
    box-shadow: 0 4px 8px rgba(0,0,0,0.08);
}
.autocomplete-suggestion {
    padding: 10px 12px;
    cursor: pointer;
    border-top: 1px solid #f1f1f1;
}
.autocomplete-suggestion:first-child {
    border-top: none;
}
.autocomplete-suggestion:hover {
    background-color: #f8f9fa;
}
.autocomplete-highlight {
    font-weight: 600;
}
.autocomplete-empty {
    padding: 10px 12px;
    color: #6c757d;
}
</style>
<script>
$(document).ready(function() {
    function highlightMatch(text, term) {
        if (!term) return text;
        var pattern = new RegExp('(' + term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'ig');
        return text.replace(pattern, '<span class="autocomplete-highlight">$1</span>');
    }

    var fetchTimeout = null;
    var $input = $('#clientNameSearch');
    var $suggestions = $('#clientNameSuggestions');
    var autocompleteUrl = '{{ route('client.autocomplete') }}';

    function hideSuggestions() {
        $suggestions.addClass('d-none').empty();
    }

    function renderSuggestions(items, term) {
        $suggestions.empty();

        if (!items || items.length === 0) {
            $suggestions.append('<div class="autocomplete-empty">No results found</div>');
            $suggestions.removeClass('d-none');
            return;
        }

        items.forEach(function(item) {
            var html = '<div class="autocomplete-suggestion" data-value="' + item.replace(/"/g, '&quot;') + '">' + highlightMatch(item, term) + '</div>';
            $suggestions.append(html);
        });

        $suggestions.removeClass('d-none');
    }

    $input.on('input', function() {
        var term = $.trim($(this).val());

        if (fetchTimeout) {
            clearTimeout(fetchTimeout);
        }

        if (term.length === 0) {
            hideSuggestions();
            return;
        }

        fetchTimeout = setTimeout(function() {
            $.ajax({
                url: autocompleteUrl,
                method: 'GET',
                data: { term: term },
                dataType: 'json',
                success: function(response) {
                    renderSuggestions(response, term);
                },
                error: function() {
                    hideSuggestions();
                }
            });
        }, 300);
    });

    $suggestions.on('click', '.autocomplete-suggestion', function() {
        var value = $(this).data('value');
        $input.val(value);
        hideSuggestions();
    });

    $(document).on('click', function(event) {
        if (!$(event.target).closest($input).length && !$(event.target).closest($suggestions).length) {
            hideSuggestions();
        }
    });
});
</script>
@endpush
