   <header class="topbar">
       <div style="display:flex;align-items:center"><button class="mobile-toggle"
               onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
           <div class="crumb">หน้าหลัก&nbsp; &nbsp;<b>ภาพรวมระบบ</b></div>
       </div>
       <div class="top-actions"><select class="year-select" id="yearFilter" aria-label="เลือกปีงบประมาณ">
               <option value="2569">ปีงบประมาณ 2569</option>
               <option value="2568">ปีงบประมาณ 2568</option>
               <option value="2567">ปีงบประมาณ 2567</option>
           </select>
           <div class="user">
               <a href="/BudgetManagement/auth/logout.php" class="btn btn-danger">
                   Logout
               </a>
           </div>
       </div>

   </header>