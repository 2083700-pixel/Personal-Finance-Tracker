<!DOCTYPE html>
<html>
    <head>
        <title>Personal Finance Tracker</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>    
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>  
    </head>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin:10px;
            background-color: #F1F5F9;
        }

        p{
            color: #45556C;
        }

        #transactionFormTitle {
            font-size: 24px;
            font-weight: bold;
            color: #0F172B;
            margin: 0;
            margin-bottom: 15px;
        }

        label{
            color: #314158;
        }

        .dashbord {
            display: flex;
            gap: 20px;
        }

        .transactionForm{
            background-color: #fff;
            padding: 20px;
            border: 1px solid #E2E8F0;
            border-radius: 20px;
            width: 30%;
        }

        

        .expense.active, .income.active {
            background-color: #E7000B;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 10px;
        }

        .income.active {
            background-color: #00A63E;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 10px;
        }

        .expense, .income{
            background-color: #F1F5F9;
            color: #314158;
            padding: 10px;
            border: none;
            border-radius: 10px;
            width: 100%;
            cursor: pointer;
        }

        .typeButtons{
            display: flex;
            gap: 5px;
            margin: 15px;
            margin-top: 10px;
        }

        input, textarea {
            border: 1px solid #CAD5E2;
            border-radius: 5px;
            padding: 10px;
            width: -webkit-fill-available;
            margin: 10px 0 10px 0;
        }

        #submitButton {
            background-color: #0F172B;
            color: white;
        }

        .dashboard {
            display: flex;
            gap: 30px;
        }

        .summaryCardsContainer {
            width: 100%;
        }

        .summaerCards {
            display: flex;
            gap: 30px;
            width: 100%;
        }

        .balanceCard, .incomeCard, .expensesCard  {
            padding: 20px;
            border-radius: 20px;
            width: 100%;
            color: white;
        }

        .title svg {
            fill: white;
            padding: 8px;
            background: #FFFFFF1A;
            border-radius: 10px;
        }

        .balanceCard {
            background: #1D293D;
        }

        .incomeCard {
            background: #00C950;
        }
        
        .expensesCard {
            background: #FB2C36;
        }

        .title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 100;
        }

        .transactionHistory {
            margin-top: 30px;
            background-color: #fff;
            padding: 20px;
            border: 1px solid #E2E8F0;
            border-radius: 20px;
            text-align: center;
        }

        .transactionHeader, .dataContainer, .amount-delete {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .dataContainer {
            background-color: #F8FAFC;
            margin: 10px 0 10px 0;
            border-radius: 10px;
            padding: 20px;
        }

        .filterAll, .filterIncome, .filterExpenses {
            background: #F1F5F9;
            border: none;
            padding: 10px;
            border-radius: 10px;
            cursor: pointer;
        }

        .filterAll.active, .filterIncome.active, .filterExpenses.active {
            background: #0F172B;
            color: white;
        }

        .icon-title, .date, .transactionsChart{
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .amount-delete {
            gap: 10px
        }

        .title-date {
            line-height: 0px;
        }

        .editTransactionForm {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            overflow-y: auto;
            scrollbar-width: none;
        }

        .editTransactionForm.active {
            display: block;
        }

        .editTransactionForm .transactionContent {
            background-color: #fff;
            width: 30%;
            padding: 20px;
            border: 1px solid #E2E8F0;
            border-radius: 20px;
            margin: auto;
        }

        #closeBtn {
            background-color: #F1F5F9;
            color: #314158;
            border: none;
            border-radius: 5px;
            padding: 10px;
            width: -webkit-fill-available;
        }

        .transactionsChart{
            margin-top: 20px;
        }

        .chart-container {
            padding: 20px;
            background: white;
            border-radius: 20px;
            border: 1px solid #E2E8F0;
        }
    </style>
    <body>
        <h1>Personal Finance Tracker</h1>
        <p>Manage your income and expenses</p>
        <div class="dashboard">
            <div class="transactionForm">
                <div class="transactionContent">
                    <p id="transactionFormTitle">Add Transaction</p>
                    <form id=transactionForm>
                        <label>Type</label><br>
                            <div class="typeButtons">
                                <button id="expense" class="expense active">Expense</button>
                                <button id="income" class="income">Income</button>
                            </div>
                        <label>Amount</label><br>
                            <input type="number" name="amount" id="amount" placeholder="$ 0.00"><br>
                        <label>Category</label><br>
                            <input type="text" name="category" id="category" placeholder="Category"><br>
                        <label>Description</label><br>
                            <textarea name="description" id="description" placeholder="Optional notes"></textarea><br>
                        <label>Date</label><br>
                            <input type="date" name="date" id="date" max="{{now()->format('Y-m-d')}}"><br>
                        <input type="submit" id="submitButton" value="+ Add Transaction">
                    </form>
                </div>
            </div>
            <div class="summaryCardsContainer">
                <div class="summaerCards">
                    <div class="balanceCard">
                        <div class="title">
                            <svg data-name="Layer 1" style="width: 25px; height: 25px;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120"><path d="M113.55 60h-3.87V29.68H14.84A14.86 14.86 0 0 1 0 14.84 14.53 14.53 0 0 1 4.39 4.35 14.48 14.48 0 0 1 14.84 0h85.8v25.81h12.91zM14.84 3.87a10.68 10.68 0 0 0-7.71 3.22 10.72 10.72 0 0 0-3.26 7.75 11 11 0 0 0 11 11h81.91V3.87zM109.68 85.81h3.87v6.45h-3.87z"/><path d="M113.55 120H21.29A21.31 21.31 0 0 1 0 98.71V14.84h3.87v83.87a17.43 17.43 0 0 0 17.42 17.42h88.39V92.26h3.87z"/><path d="M120 87.74H66.45a14.84 14.84 0 1 1 0-29.67H120zM66.45 61.93a11 11 0 0 0 0 21.94h49.68V61.93zM14.84 12.9h70.97v3.87H14.84z"/><path d="M66.45 78.06a5.16 5.16 0 1 1 5.16-5.16 5.17 5.17 0 0 1-5.16 5.16zm0-6.45a1.29 1.29 0 0 0-1.29 1.29c0 1.43 2.58 1.43 2.58 0a1.29 1.29 0 0 0-1.29-1.29z"/></svg>
                            <h3>Balance</h3>
                        </div>
                        <h1 id="balanceAmount">$0.00</h1>
                    </div>
                    <div class="incomeCard">
                        <div class="title">
                            <svg viewBox="0 0 24 24" width="25px" height="25px" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#ffff" transform="rotate(0)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <!-- Uploaded to: SVG Repo, www.svgrepo.com, Generator: SVG Repo Mixer Tools --> <title>ic_fluent_arrow_trending_24_regular</title> <desc>Created with Sketch.</desc> <g id="🔍-System-Icons" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="ic_fluent_arrow_trending_24_regular" fill="#ffff" fill-rule="nonzero"> <path d="M13.748109,5.5 L21.3019242,5.50051747 L21.4021456,5.51444244 L21.4021456,5.51444244 L21.5009898,5.54204665 L21.5009898,5.54204665 L21.5612467,5.5675979 L21.5612467,5.5675979 C21.6405078,5.60246184 21.7147377,5.6531499 21.779948,5.71835585 L21.8206583,5.76240015 L21.8206583,5.76240015 L21.8642064,5.81878079 L21.8642064,5.81878079 L21.9183676,5.90890372 L21.9183676,5.90890372 L21.9570435,5.99922163 L21.9570435,5.99922163 L21.9762122,6.06329705 L21.9762122,6.06329705 L21.9898018,6.12730035 L21.9898018,6.12730035 L21.9991454,6.22150278 L21.9991454,6.22150278 L21.9996358,13.7538905 C21.9996358,14.168104 21.6638494,14.5038905 21.2496358,14.5038905 C20.86994,14.5038905 20.5561448,14.2217366 20.5064824,13.855661 L20.4996358,13.7538905 L20.4991881,8.059 L12.7803479,15.7792573 C12.5140876,16.0455355 12.0974196,16.069753 11.8038008,15.8519026 L11.7196801,15.7792854 L8.74919829,12.8089181 L3.27951815,18.2785982 C2.98662493,18.5714914 2.5117512,18.5714914 2.21885798,18.2785982 C1.95259142,18.0123316 1.92838537,17.5956679 2.14623983,17.3020565 L2.21885798,17.217938 L8.21885798,11.217938 C8.48512091,10.9516751 8.90177775,10.9274656 9.19538927,11.1453121 L9.27950793,11.2179278 L12.2499719,14.1882773 L19.4371881,7 L13.748109,7 C13.3684132,7 13.054618,6.71784612 13.0049556,6.35177056 L12.998109,6.25 C12.998109,5.87030423 13.2802629,5.55650904 13.6463384,5.50684662 L13.748109,5.5 Z" id="🎨-Color"> </path> </g> </g> </g></svg>
                            <h3>Income</h3>
                        </div>
                        <h1 id="incomeAmount">$0.00</h1>
                    </div>
                    <div class="expensesCard">
                        <div class="title">
                        <svg viewBox="0 0 24 24" width="25px" height="25px" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#ffff" transform="rotate(90)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <!-- Uploaded to: SVG Repo, www.svgrepo.com, Generator: SVG Repo Mixer Tools --> <title>ic_fluent_arrow_trending_24_regular</title> <desc>Created with Sketch.</desc> <g id="🔍-System-Icons" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="ic_fluent_arrow_trending_24_regular" fill="#ffff" fill-rule="nonzero"> <path d="M13.748109,5.5 L21.3019242,5.50051747 L21.4021456,5.51444244 L21.4021456,5.51444244 L21.5009898,5.54204665 L21.5009898,5.54204665 L21.5612467,5.5675979 L21.5612467,5.5675979 C21.6405078,5.60246184 21.7147377,5.6531499 21.779948,5.71835585 L21.8206583,5.76240015 L21.8206583,5.76240015 L21.8642064,5.81878079 L21.8642064,5.81878079 L21.9183676,5.90890372 L21.9183676,5.90890372 L21.9570435,5.99922163 L21.9570435,5.99922163 L21.9762122,6.06329705 L21.9762122,6.06329705 L21.9898018,6.12730035 L21.9898018,6.12730035 L21.9991454,6.22150278 L21.9991454,6.22150278 L21.9996358,13.7538905 C21.9996358,14.168104 21.6638494,14.5038905 21.2496358,14.5038905 C20.86994,14.5038905 20.5561448,14.2217366 20.5064824,13.855661 L20.4996358,13.7538905 L20.4991881,8.059 L12.7803479,15.7792573 C12.5140876,16.0455355 12.0974196,16.069753 11.8038008,15.8519026 L11.7196801,15.7792854 L8.74919829,12.8089181 L3.27951815,18.2785982 C2.98662493,18.5714914 2.5117512,18.5714914 2.21885798,18.2785982 C1.95259142,18.0123316 1.92838537,17.5956679 2.14623983,17.3020565 L2.21885798,17.217938 L8.21885798,11.217938 C8.48512091,10.9516751 8.90177775,10.9274656 9.19538927,11.1453121 L9.27950793,11.2179278 L12.2499719,14.1882773 L19.4371881,7 L13.748109,7 C13.3684132,7 13.054618,6.71784612 13.0049556,6.35177056 L12.998109,6.25 C12.998109,5.87030423 13.2802629,5.55650904 13.6463384,5.50684662 L13.748109,5.5 Z" id="🎨-Color"> </path> </g> </g> </g></svg>
                            <h3>Expense</h3>
                        </div>
                        <h1 id="expenseAmount">$0.00</h1>
                    </div>
                </div>
            </div>
        </div>
        <div id="transactionsChart" class="transactionsChart"></div>
        <div id="transactionHistory" class="transactionHistory">
            <div class="transactionHeader">
                <p>Transaction History</p>
                <div class="transactionHistoryFilter">
                    <button id="filterAll" class="filterAll active">All</button>
                    <button id="filterIncome" class="filterIncome">Income</button>
                    <button id="filterExpenses" class="filterExpenses">Expenses</button>
                </div>
            </div>
            <div id="transactionData" class="transactionData">
                <p>No transactions yet. Add your first transaction to get started!</p>
            </div>
        </div>

        <!-- Edit Modal -->
         <div id="editModal" class="editTransactionForm">
            <div class="transactionContent">
                <p id="transactionFormTitle">Edit Transaction</p>
                <form id=editTransactionForm>
                    <input type="hidden" name="transaction_id" id="transaction_id">
                    <label>Type</label><br>
                        <div class="typeButtons">
                            <button id="editExpense" class="expense">Expense</button>
                            <button id="editIncome" class="income">Income</button>
                        </div>
                    <label>Amount</label><br>
                        <input type="number" name="amount" id="editAmount" placeholder="$ 0.00"><br>
                    <label>Category</label><br>
                        <input type="text" name="category" id="editCategory" placeholder="Category"><br>
                    <label>Description</label><br>
                        <textarea name="description" id="editDescription" placeholder="Optional notes"></textarea><br>
                    <label>Date</label><br>
                        <input type="date" name="date" id="editDate" max="{{now()->format('Y-m-d')}}"><br>
                    <input type="submit" id="submitButton" value="Update Transaction">
                </form>
                <button id="closeBtn" onclick="closeModal()"> Cancel </button>
            </div>
        </div>
    </body>
</html>
<script>
    const expenseBtn = document.getElementById('expense');
    const incomeBtn = document.getElementById('income');
    const transactionForm = document.getElementById('transactionForm');
    const filterAllBtn = document.getElementById('filterAll');
    const filterIncomeBtn = document.getElementById('filterIncome');
    const filterExpensesBtn = document.getElementById('filterExpenses');
    const editTransactionModal = document.getElementById('editModal');
    
    function closeModal () {
        editTransactionModal.classList.remove('active');
    }

    filterAllBtn.addEventListener('click', function(event) {
        event.preventDefault();
        filterIncomeBtn.classList.remove('active');
        filterExpensesBtn.classList.remove('active');
        filterAllBtn.classList.add('active');
        fetchIncomeExpense("All");
    });

    filterIncomeBtn.addEventListener('click', function(event) {
        event.preventDefault();
        filterAllBtn.classList.remove('active');
        filterExpensesBtn.classList.remove('active');
        filterIncomeBtn.classList.add('active');
        fetchIncomeExpense("Income");
    });

    filterExpensesBtn.addEventListener('click', function(event) {
        event.preventDefault();
        filterIncomeBtn.classList.remove('active');
        filterAllBtn.classList.remove('active');
        filterExpensesBtn.classList.add('active');
        fetchIncomeExpense("Expense");
    });

    expenseBtn.addEventListener('click', function(event) {
        event.preventDefault();
        expenseBtn.classList.add('active');
        incomeBtn.classList.remove('active');
    });

    incomeBtn.addEventListener('click', function(event) {
        event.preventDefault();
        expenseBtn.classList.remove('active');
        incomeBtn.classList.add('active');
    });

    if (transactionForm) {
        transactionForm.addEventListener('submit', function(event) {
            event.preventDefault();

            let transactionType = expenseBtn.classList.contains('active') ? 'expense' : 'income';
            const data = new FormData(transactionForm);
            
            $.ajax({
                url: '/add-transaction',
                type: 'POST',
                data: {
                    type: transactionType,
                    amount: data.get('amount'),
                    category: data.get('category'),
                    description: data.get('description'),
                    date: data.get('date'),
                },
                headers: { "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content },
                success: function(response) {
                    if (response.response == 'success') {
                        alert(response.message);
                        transactionForm.reset();
                        fetchIncomeExpense();
                    }
                    else {
                        alert(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    alert('Error adding transaction: ' + error);
                }
            });
        });
    }

    function renderTransactionTable(transactions){
        const transactionData = document.getElementById('transactionData');
        transactionData.innerHTML = "";

        if (transactions.length === 0) {
            const p = document.createElement('p');
            p.innerHTML = "No transactions yet. Add your first transaction to get started!";
            transactionData.appendChild(p);
        }
        else {
            transactions.forEach((data) => {
                const formatAmount =  new Intl.NumberFormat('en-US', {
                        style: 'currency',
                        currency: 'USD',
                    }).format(data.amount);
                const transactionDataHTML = 
                    `<div class="dataContainer">
                        <div class="icon-title">
                            ${data.type == 'income' ? 
                                `<svg viewBox="0 0 24 24" fill="none" style="background: #DCFCE7; padding: 8px; border-radius: 10px;" height="25"  width="25" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="#00A63E" stroke-width="2"></path> <path d="M12 8L12 16" stroke="#00A63E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M15 11L12.087 8.08704V8.08704C12.039 8.03897 11.961 8.03897 11.913 8.08704V8.08704L9 11" stroke="#00A63E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>`
                                : 
                                `<svg viewBox="0 0 24 24" fill="none" style="background: #FFE2E2; padding: 8px; border-radius: 10px;" height="25"  width="25" xmlns="http://www.w3.org/2000/svg" transform="rotate(180)"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="#E7000B" stroke-width="2"></path> <path d="M12 8L12 16" stroke="#E7000B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M15 11L12.087 8.08704V8.08704C12.039 8.03897 11.961 8.03897 11.913 8.08704V8.08704L9 11" stroke="#E7000B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>`
                            }
                            <div class="title-date">
                                <div class="title">
                                    <p style="color: #0F172B;">${data.category.charAt(0).toUpperCase() + data.category.slice(1)}</p>
                                    <svg viewBox="0 0 16 16" fill="none" height="5"  width="5" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle cx="8" cy="8" r="8" fill="#000000"></circle> </g></svg>
                                </div>
                                <div class="date">
                                    <p style="color: #62748E;">${(new Date(data.date)).toDateString()}</p>
                                    <p style="color: #62748E;">${data.description ? data.description : ''}</p>
                                </div>
                            </div>
                        </div>
                        <div class="amount-delete">
                            <p ${data.type == 'income' ? 'style="color: #00A63E"' : 'style="color: #E7000B"'}>${data.type == 'income' ? '+' : '-'}${formatAmount}</p>
                            <div class="actionBtn">
                                <svg id="editBtn" class="editBtn" data-id="${data.transaction_id}" viewBox="0 0 24 24" height="20"  width="20" style="cursor: pointer;" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M21.2799 6.40005L11.7399 15.94C10.7899 16.89 7.96987 17.33 7.33987 16.7C6.70987 16.07 7.13987 13.25 8.08987 12.3L17.6399 2.75002C17.8754 2.49308 18.1605 2.28654 18.4781 2.14284C18.7956 1.99914 19.139 1.92124 19.4875 1.9139C19.8359 1.90657 20.1823 1.96991 20.5056 2.10012C20.8289 2.23033 21.1225 2.42473 21.3686 2.67153C21.6147 2.91833 21.8083 3.21243 21.9376 3.53609C22.0669 3.85976 22.1294 4.20626 22.1211 4.55471C22.1128 4.90316 22.0339 5.24635 21.8894 5.5635C21.7448 5.88065 21.5375 6.16524 21.2799 6.40005V6.40005Z" stroke="#90A1B9" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M11 4H6C4.93913 4 3.92178 4.42142 3.17163 5.17157C2.42149 5.92172 2 6.93913 2 8V18C2 19.0609 2.42149 20.0783 3.17163 20.8284C3.92178 21.5786 4.93913 22 6 22H17C19.21 22 20 20.2 20 18V13" stroke="#90A1B9" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
                                <svg id="deleteBtn" class="deleteBtn" data-id="${data.transaction_id}" viewBox="0 0 32 32" height="20"  width="20" style="cursor: pointer;" enable-background="new 0 0 32 32" id="Editable-line" version="1.1" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#90A1B9"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d=" M25,10H7v17c0,1.105,0.895,2,2,2h14c1.105,0,2-0.895,2-2V10z" fill="none" id="XMLID_129_" stroke="#90A1B9" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-width="2"></path><path d=" M20,7h-8V5c0-1.105,0.895-2,2-2h4c1.105,0,2,0.895,2,2V7z" fill="none" id="XMLID_145_" stroke="#90A1B9" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-width="2"></path><path d=" M28,10H4V8c0-0.552,0.448-1,1-1h22c0.552,0,1,0.448,1,1V10z" fill="none" id="XMLID_146_" stroke="#90A1B9" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-width="2"></path><line fill="none" id="XMLID_148_" stroke="#90A1B9" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-width="2" x1="16" x2="16" y1="15" y2="24"></line><line fill="none" id="XMLID_147_" stroke="#90A1B9" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-width="2" x1="12" x2="12" y1="15" y2="24"></line><line fill="none" id="XMLID_149_" stroke="#90A1B9" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-width="2" x1="20" x2="20" y1="15" y2="24"></line></g></svg>
                            </div>
                        </div>
                    </div>`
                
                document.getElementById('transactionData').innerHTML += transactionDataHTML;
            }); 
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const container = document.getElementById('transactionData');

        container.addEventListener('click', (e) => {
            if (e.target.classList.contains('editBtn')) {
                const transactionId = e.target.dataset.id;
        
                $.ajax({
                    url: '/get-transaction-details',
                    data: { transaction_id: transactionId },
                    type: 'GET',
                    success: function(response) {
                        if (response.response == 'success'){
                            const transactionData = response.transactions;
                            document.getElementById('transaction_id').value = transactionData[0].transaction_id;
                            document.getElementById('editAmount').value = transactionData[0].amount;
                            document.getElementById('editCategory').value = transactionData[0].category;
                            document.getElementById('editDescription').value = transactionData[0].description;
                            
                            const rawDate = new Date(transactionData[0].date);
                            const formattedDate = rawDate.toISOString().split('T')[0];
                            document.getElementById('editDate').value = formattedDate;

                            if (transactionData[0].type == 'income') {
                                document.getElementById('editIncome').classList.add('active');
                                document.getElementById('editExpense').classList.remove('active');
                            } else {
                                document.getElementById('editExpense').classList.add('active');
                                document.getElementById('editIncome').classList.remove('active');
                            }

                            document.getElementById('editIncome').addEventListener('click', function(event) {
                                event.preventDefault();
                                document.getElementById('editIncome').classList.add('active');
                                document.getElementById('editExpense').classList.remove('active');
                            });

                            document.getElementById('editExpense').addEventListener('click', function(event) {
                                event.preventDefault();
                                document.getElementById('editExpense').classList.add('active');
                                document.getElementById('editIncome').classList.remove('active');
                            });
                            editTransactionModal.classList.add('active');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching transaction details: ' + error);
                    }
                })
            }

            if (e.target.classList.contains('deleteBtn')) {
                const transactionId = e.target.dataset.id;

                $.ajax({
                    url: '/delete-transaction',
                    type: 'GET',
                    data: {transactionId: transactionId},
                    success: function(response) {
                        if (response.response == 'success') {
                            alert(response.message);
                            fetchIncomeExpense();
                        }
                    }
                });
            }
        });
    });

    const editTransactionForm = document.getElementById('editTransactionForm');
    if (editTransactionForm) {
        editTransactionForm.addEventListener('submit', function(event) {
            event.preventDefault();

            let transactionType = document.getElementById('editExpense').classList.contains('active') ? 'expense' : 'income';
            const data = new FormData(editTransactionForm);
        
            $.ajax({
                url: '/edit-transaction',
                type: 'POST',
                data: {
                    type: transactionType,
                    transaction_id: data.get('transaction_id'),
                    amount: data.get('amount'),
                    category: data.get('category'),
                    description: data.get('description'),
                    date: data.get('date'),
                },
                headers: { "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content },
                success: function(response) {
                    if (response.response == 'success') {
                        alert(response.message);
                        transactionForm.reset();
                        fetchIncomeExpense();
                        editTransactionModal.classList.remove('active');
                    }
                    else {
                        alert(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    alert('Error adding transaction: ' + error);
                }
            });
        });
    }

    function renderChart(spendingByCategory, monthlyOverview) {
        const transactionsChart = document.getElementById('transactionsChart');
        transactionsChart.innerHTML = "";

        const innerHTML = `
            <div class="chart-container" style="width: 48%;">
                <h2>Spending by Category</h2>
                <canvas id="spendingByCategoryChart"></canvas>
            </div>
            <div class="chart-container" style="width: 48%;">
                <h2>Monthly Overview</h2>
                <canvas id="monthlyOverviewChart"></canvas>
            </div>
        `
        transactionsChart.innerHTML = innerHTML;
        const categories = spendingByCategory.map(item => item.category);
        const percentage = spendingByCategory.map(item => item.percentage);

        const month = monthlyOverview.map(item => item.month);
        const total_income = monthlyOverview.map(item => item.total_income);
        const total_expense = monthlyOverview.map(item => item.total_expense);
        
        const ctx = document.getElementById('spendingByCategoryChart').getContext('2d');
        const renderSpendingByCategory = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: categories,
                datasets: [{
                    label: 'Spending by Category',
                    data: percentage,
                    backgroundColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    datalabels: {
                        formatter: (value, context) => {
                            return value + '%';
                        },
                        color: '#fff',
                    }
                }
            }
        })

        const moc = document.getElementById('monthlyOverviewChart').getContext('2d');
        const renderMonthlyOverview = new Chart(moc, {
            type: 'bar',
            data: {
                labels: month,
                datasets: [{
                    label: 'Income',
                    data: total_income,
                    backgroundColor: '#00C950'
                },
                {
                    label: 'Expense',
                    data: total_expense,
                    backgroundColor: '#FF3B30'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            }
        })
    }

    function fetchIncomeExpense(filter) {
        $.ajax({
            url: '/fetch-income-expense',
            data: { filter: filter },
            type: 'GET',
            success: function(response) {
                if (response.response == 'success'){
                    console.log(response);
                    renderTransactionTable(response.transactions);
                    renderChart(response.spendingByCategory, response.monthlyOverview);

                    const balanceAmount =  new Intl.NumberFormat('en-US', {
                        style: 'currency',
                        currency: 'USD',
                    }).format(response.balance);

                    const incomeAmount =  new Intl.NumberFormat('en-US', {
                        style: 'currency',
                        currency: 'USD',
                    }).format(response.totalIncome);

                    const ExpenseAmount =  new Intl.NumberFormat('en-US', {
                        style: 'currency',
                        currency: 'USD',
                    }).format(response.totalExpense);

                    document.getElementById('balanceAmount').innerHTML = balanceAmount;
                    document.getElementById('incomeAmount').innerHTML = incomeAmount;
                    document.getElementById('expenseAmount').innerHTML = ExpenseAmount;
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching income and expense: ' + error);
            }
        })
    }

    fetchIncomeExpense();
</script>