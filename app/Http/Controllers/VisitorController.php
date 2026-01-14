<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visitor;
use App\Models\Quotation; 
use App\Models\DemoDetail;
use App\Models\Product;
use App\Models\ProductModel;
use App\Models\QuotationProduct;
use App\Models\ExistingVisitor;
use App\Models\Payment;
use App\Models\AsmDetail;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Log;


class VisitorController extends Controller
{

    public function create()
    {

        $existing_visitors = DB::table('existing_visitors')->select('id', 'customer_name')->get();
        $today = Carbon::now()->format('Y-m-d');
        
        $visitorId = session('visitorId');

        return view('visitor.create', compact('existing_visitors', 'today', 'visitorId'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'final_customer_name' => 'required|string|max:255',
            'date' => 'required|date',
            'address' => 'required|string',
            'district' => 'required|string',
            'email' => 'required|email',
            'contact_no' => 'required|string|max:15',
            'requirement_of_demo' => 'required|string',
            'website_address' => 'nullable|url',
            'products' => 'nullable|string',
            'brands' => 'nullable|string',
            'visiting_card' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
        ]);
    

        $customerName = $request->final_customer_name;
    
        $visitor = new Visitor();
        $visitor->customer_name = $customerName;
        $visitor->date = $request->date;
        $visitor->address = $request->address;
        $visitor->district = $request->district;
        $visitor->email = $request->email;
        $visitor->contact_no = $request->contact_no;
        $visitor->requirement_of_demo = $request->requirement_of_demo;
        $visitor->website_address = $request->website_address;
        $visitor->products = $request->products;
        $visitor->brands = $request->brands;
    

        if ($request->hasFile('visiting_card')) {
            $file = $request->file('visiting_card');
    

            if ($file->isValid()) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('visiting_cards', $fileName, 'public');
                $visitor->visiting_card = $path;
            }
        }

        $visitor->save();
    
        return redirect()->route('visitor.create')->with(['success' => 'Visitor details saved successfully!','visitorId' => $visitor->id ]);
    }
    

    public function getExistingVisitors()
    {
        $existingVisitors = ExistingVisitor::select('id', 'customer_name')->get();
        
        return response()->json($existingVisitors);
    }

public function createDemoForm($visitorId)
{
    $visitor = Visitor::findOrFail($visitorId);
    $products = Product::all();

    // ✅ Check if demo already exists
    $existingDemo = DemoDetail::where('visitor_id', $visitorId)->first();

    return view('visitor.demo', [
        'products' => $products,
        'customer_name' => $visitor->customer_name,
        'visitorId' => $visitor->id,
        'demoExists' => $existingDemo ? true : false,
        'existingDemo' => $existingDemo,
    ]);
}

public function storeDemoDetails(Request $request)
{
    $request->validate([
        'visitor_id' => 'required|exists:visitors,id', 
        'demo_given_at' => 'required|date',
        'dealer_name' => 'required|string',
        'place_of_demo' => 'required|string',
        'district' => 'required|string',
        'product' => 'required|string',
        'attendees' => 'nullable|string',
        'requirement' => 'nullable|string',
        'category' => 'nullable|string',
        'status' => 'nullable|string',
        'remarks' => 'nullable|string',
    ]);

    // ✅ Check if a demo already exists for this visitor
    $existingDemo = DemoDetail::where('visitor_id', $request->visitor_id)->first();

    if ($existingDemo) {
        // Redirect to demo view page or show message
        return redirect()
            ->route('visitor.demo', ['visitorId' => $request->visitor_id])
            ->with([
                'info' => 'Demo details already exist!',
                'visitorId' => $request->visitor_id
            ]);
    }

    // Store new demo
    DemoDetail::create([
        'visitor_id' => $request->visitor_id, 
        'dealer_name' => $request->dealer_name,
        'place_of_demo' => $request->place_of_demo,
        'district' => $request->district,
        'product' => $request->product,
        'attendees' => $request->attendees,
        'requirement' => $request->requirement,
        'category' => $request->category,
        'status' => $request->status,
        'demo_given_at' => $request->demo_given_at,
        'remarks' => $request->remarks,
    ]);

    return redirect()
        ->route('visitor.demo', ['visitorId' => $request->visitor_id])
        ->with([
            'success' => 'Demo details saved successfully!',
            'visitorId' => $request->visitor_id
        ]);
}

public function showDemoDetails($visitorId)
{
    $demo = DemoDetail::where('visitor_id', $visitorId)->firstOrFail();
    $visitor = Visitor::findOrFail($visitorId);
    $product = Product::find($demo->product); // assuming `product` field stores product_id

    return view('visitor.view_demo_details', [
        'demo' => $demo,
        'visitor' => $visitor,
        'product' => $product,
    ]);
}



public function createQuotation($visitorId)
{
    // Check if a quotation already exists
    $existingQuotation = Quotation::where('visitor_id', $visitorId)->first();

    if ($existingQuotation) {
        return redirect()->route('visitor.quotationShow', $visitorId)
            ->with('info', 'Quotation already exists for this visitor.');
    }

    // Generate next serial number
    $lastSerial = DB::table('quotations')->orderBy('id', 'desc')->value('serial_no');
    $nextNumber = 1;

    if ($lastSerial && preg_match('/QO-(\d+)/', $lastSerial, $matches)) {
        $nextNumber = intval($matches[1]) + 1;
    }

    $nextSerial = 'QO-' . $nextNumber;

    $products = Product::all();
    $productModels = ProductModel::all();
    $asmDetails = AsmDetail::all();

    return view('visitor.quotation', compact('visitorId', 'nextSerial', 'products', 'productModels', 'asmDetails'));
}
   
    public function storeQuotation(Request $request, $visitorId)
    {
        try {
            DB::beginTransaction();
         
            $validatedQuotation = $request->validate([
                'serial_no' => 'required|string|unique:quotations,serial_no',
                'customer_name' => 'required|string',
                'address' => 'nullable|string',
                'date' => 'nullable|date',
                'district' => 'nullable|string',
                'warranty' => 'nullable|numeric',
                'freight' => 'nullable|string',
                'payment' => 'nullable|string',
                'delivery' => 'nullable|string',
                'installation' => 'nullable|string',
                'training' => 'nullable|string',
                'asm_name' => 'nullable|string',
                'asm_phone_no' => 'nullable|string',

            ]);
    
            $validatedQuotation['visitor_id'] = $visitorId;
            $validatedQuotation['status'] = 'pending';
      
            $quotation = Quotation::create($validatedQuotation);
    
            if (!$quotation) {
                throw new \Exception('Failed to create quotation.');
            }
        
            $totalInclGstSum = 0;
      
            if ($request->has('products') && is_array($request->products)) {
                foreach ($request->products as $productItem) {
                    $validatedProduct = Validator::make($productItem, [
                        'sno' => 'required|numeric',
                        'product_name' => 'required|exists:products,id',
                        'model_type' => 'nullable|string',
                        'ram' => 'nullable|string',
                        'rom' => 'nullable|string',
                        'other_details' => 'nullable|string',
                        'qty' => 'nullable|integer',
                        'unit_price' => 'nullable|numeric',
                        'total_price' => 'nullable|numeric',
                        'gst_value' => 'nullable|integer',
                        'unit_price_gst_value' => 'nullable|numeric',  
                        'total_price_incl_gst' => 'nullable|numeric',
                        'all_products_total_price' => 'nullable|numeric',
                    ])->validate();
    
                    $product = Product::find($validatedProduct['product_name']);
    
                    $validatedProduct['product_name'] = $product ? $product->name : 'Unknown Product';
    
                    if (!empty($validatedProduct['model_type'])) {
                        $model = ProductModel::where('model_name', $validatedProduct['model_type'])->first();
                        $validatedProduct['model_type'] = $model ? $model->model_name : 'Unknown Model';
                    }
    
                    $validatedProduct['quotation_id'] = $quotation->id;
                    $validatedProduct['quotation_serial_no'] = $validatedQuotation['serial_no'];
    
                  
                    $totalInclGstSum += $validatedProduct['total_price_incl_gst'] ?? 0;
    

                    QuotationProduct::create($validatedProduct);
                }
            }
    
            $quotation->update([
                'all_products_total_price' => $totalInclGstSum,
                'asm_name' => $validatedQuotation['asm_name'] ?? 'Unknown ASM',
                'asm_phone_no' => $validatedQuotation['asm_phone_no'] ?? '',
            ]);
    
            DB::commit();
    
            return redirect()->route('visitor.list', ['visitorId' => $visitorId])
                ->with(['success' => 'Quotation and products saved successfully!', 'visitorId' => $visitorId]);
    
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Quotation Error: ' . $e->getMessage());
    
            return redirect()->back()->withInput()->withErrors([
                'error' => 'Something went wrong: ' . $e->getMessage()
            ]);
        }
    }


public function list(Request $request)
{
    $selectedStatuses = $request->input('status', []);

    $visitors = Visitor::with(['demoDetail', 'quotations' => function ($query) {
        $query->orderBy('id', 'desc'); // latest first
    }])
    ->when(!empty($selectedStatuses), function ($query) use ($selectedStatuses) {
        $query->where(function ($q) use ($selectedStatuses) {
            foreach ($selectedStatuses as $status) {
                if ($status === 'no_quotation') {
                    $q->orWhereDoesntHave('quotations');
                } else {
                    $q->orWhereHas('quotations', function ($subQuery) use ($status) {
                        if ($status === 'removed') {
                            $subQuery->where('is_removed', true);
                        } else {
                            $subQuery->where('status', $status)->where('is_removed', false);
                        }
                    });
                }
            }
        });
    })
    ->orderBy('id', 'desc')
    ->get();

    return view('visitor.list', compact('visitors', 'selectedStatuses'));
}


public function showQuotationDetails($visitorID, $quotationID)
{
    $visitor = Visitor::findOrFail($visitorID);
    $quotation = Quotation::with('products')->findOrFail($quotationID);

    return view('visitor.showQuotation', compact('visitor', 'quotation'));
}

 
public function submitInvoice(Request $request, $visitorID, $quotationID)
{
    $request->validate([
        'invoice_no' => 'required|string',
        'invoice_date' => 'required|date',
    ]);

    $quotation = Quotation::where('id', $quotationID)->where('visitor_id', $visitorID)->firstOrFail();

    $quotation->invoice_no = $request->invoice_no;
    $quotation->invoice_date = $request->invoice_date;

    if ($quotation->status === 'pending') {
        $quotation->status = 'approved';
    }

    $quotation->save();

    return redirect()->route('visitor.quotationShow', [$visitorID, $quotationID])
                     ->with('success', 'Invoice submitted and status updated to approved!');
}

 public function editQuotation($visitorID, $quotationID)
{
    $quotation = Quotation::with('products')->where('id', $quotationID)->where('visitor_id', $visitorID)->firstOrFail();    
    $products = QuotationProduct::where('quotation_serial_no', $quotation->serial_no)->get();
    $productModels = ProductModel::all();
    $visitor = Visitor::findOrFail($visitorID);
    $asmDetails = AsmDetail::all();

    return view('visitor.editQuotation', compact('visitor', 'quotation', 'products', 'productModels', 'asmDetails'));
}

public function updateQuotation(Request $request, $visitorID, $quotationID)
{
    DB::beginTransaction();

    try {
        $oldQuotation = Quotation::with('products')
        ->where('id', $quotationID)
        ->where('visitor_id', $visitorID) 
        ->where('is_removed', false)
        ->firstOrFail();
        $oldQuotation->update(['status' => 'cancelled', 'is_removed' => true]);

        $lastSerial = DB::table('quotations')->orderBy('id', 'desc')->value('serial_no');
        $nextNumber = 1;
        if ($lastSerial && preg_match('/QO-(\d+)/', $lastSerial, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        }
        $newSerial = 'QO-' . $nextNumber;

        $validatedQuotation = $request->validate([
            'customer_name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'date' => 'nullable|date',
            'district' => 'nullable|string|max:255',
            'warranty' => 'nullable|string|max:255',
            'freight' => 'nullable|string|max:255',
            'payment' => 'nullable|string|max:255',
            'delivery' => 'nullable|string|max:255',
            'installation' => 'nullable|string|max:255',
            'asm_name' => 'nullable|string|max:255',
            'asm_phone_no' => 'nullable|string|max:20',
        ]);

        $newQuotation = Quotation::create(array_merge($validatedQuotation, [
            'visitor_id' => $visitorID,
            'serial_no' => $newSerial,
        ]));

        $totalInclGstSum = 0;

        if ($request->has('products') && is_array($request->products)) {
            foreach ($request->products as $productItem) {
                $validatedProduct = validator($productItem, [
                    'sno' => 'required|numeric',
                    'product_name' => 'required|string|max:255',
                    'model_type' => 'nullable|string|max:255',
                    'ram' => 'nullable|string|max:50',
                    'rom' => 'nullable|string|max:50',
                    'other_details' => 'nullable|string|max:255',
                    'qty' => 'nullable|integer|min:1',
                    'unit_price' => 'nullable|numeric',
                    'total_price' => 'nullable|numeric',
                    'gst_value' => 'nullable|integer|min:0|max:100',
                    'total_price_incl_gst' => 'nullable|numeric',
                ])->validate();

                $validatedProduct['quotation_id'] = $newQuotation->id;
                $validatedProduct['quotation_serial_no'] = $newQuotation->serial_no;

                $totalInclGstSum += $validatedProduct['total_price_incl_gst'] ?? 0;

                QuotationProduct::create($validatedProduct);
            }
        }

        $newQuotation->update(['all_products_total_price' => $totalInclGstSum]);

        DB::commit();

        return redirect()->route('visitor.list', $visitorID)
            ->with('success', 'Quotation updated and duplicated successfully!');
            
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Update Quotation Error: ' . $e->getMessage());

        return redirect()->back()->withInput()->withErrors([
            'error' => 'Something went wrong: ' . $e->getMessage()
        ]);
    }
}


public function deleteQuotation($visitorID)
{
    $visitor = Visitor::with('quotations')->findOrFail($visitorID);

    $quotation = $visitor->quotations->sortByDesc('id')->first(); 

    if ($quotation && !$quotation->is_removed) {
        $quotation->is_removed = true;
        $quotation->status = 'cancelled'; 
        $quotation->save();
    }

    return redirect()->route('visitor.list')->with('success', 'Quotation Cancelled');
}


public function printQuotation($visitorID, $quotationID)
{
    $visitor = Visitor::findOrFail($visitorID);
    $quotation = Quotation::with('products')->where('id', $quotationID)->where('visitor_id', $visitorID)->firstOrFail();
    return view('visitor.print', compact('visitor', 'quotation'));
}


public function showPaymentDetails($id)
{
    $visitor = Visitor::with(['latestQuotation.products', 'payments'])->findOrFail($id);

    return view('visitor.payment_details', [
        'visitor' => $visitor,
        'quotation' => $visitor->latestQuotation, 
    ]);
}

public function addPayment($visitorID, $quotationID)
{
    $visitor = Visitor::findOrFail($visitorID);
    $quotation = Quotation::with('products')->findOrFail($quotationID);

    return view('visitor.payment_details', compact('visitor', 'quotation'));
}

public function storePayment(Request $request, $visitorId)
{
    $request->validate([
        'payment_date' => 'required|date',
        'amount' => 'required|numeric',
        'payment_mode' => 'required|string',
        'utr_no' => 'nullable|string',
        'clearance_date' => 'nullable|date',
        'comments' => 'nullable|string',
    ]);

    $visitor = Visitor::with(['latestQuotation.products', 'payments'])->findOrFail($visitorId);
    $quotation = $visitor->latestQuotation;

    if (!$quotation) {
        return redirect()->back()->with('error', 'No quotation found for this visitor.');
    }

    $visitor->payments()->create([
        'quotation_id' => $quotation->id,
        'payment_date' => $request->payment_date,
        'amount' => $request->amount,
        'payment_mode' => $request->payment_mode,
        'utr_no' => $request->utr_no,
        'clearance_date' => $request->clearance_date,
        'comments' => $request->comments,
    ]);

    $totalPaid = $visitor->payments()->where('quotation_id', $quotation->id)->sum('amount');
    $totalAmount = $quotation->products->sum('total_price_incl_gst');

    if ($quotation->status === 'approved' && $totalPaid >= $totalAmount) {
        $quotation->status = 'completed';
        $quotation->save();
    }

    return redirect()->back()->with('success', 'Payment added successfully.');
}

public function getModels($product_id)
{
    $models = ProductModel::where('product_id', $product_id)->get(['model_name']);
    return response()->json($models);
}

public function getPrice($model_name)
{
    $model = ProductModel::where('model_name', $model_name)->first();
    return response()->json(['price' => $model ? $model->price : 0]);
}

public function asmQuotationForm()
{
    $asmDetails = AsmDetail::all(); 
    return view('quotation', compact('asmDetails'));
}


public function printPayment($id)
{
    $visitor = \App\Models\Visitor::with(['latestQuotation.products', 'payments'])->findOrFail($id);
    $quotation = $visitor->latestQuotation;

    if (!$quotation) {
        return redirect()->back()->with('error', 'No quotation found for this visitor.');
    }

    $totalAmount = $quotation->products->sum('total_price_incl_gst');
    $totalPaid = $visitor->payments()->where('quotation_id', $quotation->id)->sum('amount');

    // Ensure payment is completed
    if ($totalPaid < $totalAmount) {
        return redirect()->back()->with('error', 'Payment not yet completed.');
    }

    $pdf = Pdf::loadView('visitor.payment_receipt', [
        'visitor' => $visitor,
        'quotation' => $quotation,
        'totalAmount' => $totalAmount,
        'totalPaid' => $totalPaid,
    ]);

    return $pdf->stream('payment_receipt_' . $visitor->id . '.pdf');
}

}
