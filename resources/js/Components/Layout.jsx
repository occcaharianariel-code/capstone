import React from "react";
import { Link } from "@inertiajs/react";

export default function Layout({ children }) {
  return (
    <div>
      <nav>
        <Link href="/products">Products</Link> | 
        <Link href="/products/create">Add Product</Link>
      </nav>
      <hr />
      <main>{children}</main>
    </div>
  );
}