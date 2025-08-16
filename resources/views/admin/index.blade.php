<!DOCTYPE html>
<html>
  @include('admin.css')
  <body>
    @include('admin.header')
    <div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
      @include('admin.sidebar')
      <!-- Sidebar Navigation end-->
      <div class="page-content">
        <div class="page-header">
          @include('admin.body')
      </div>
    </div>
    <!-- JavaScript files-->
    @include('admin.adminjs')
    <!-- End of JavaScript files-->
  </body>
</html>