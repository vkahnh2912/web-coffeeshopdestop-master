/**
 * Vietnamese Provinces / Districts / Wards cascading address selector
 * Includes rich built-in data (works 100% offline/localhost)
 */
const VN_LOCATIONS = {
  "Yên Bái": {
    "TP. Yên Bái": ["P. Đồng Tâm", "P. Nguyễn Thái Học", "P. Yên Ninh", "P. Minh Tân", "P. Hồng Hà", "P. Nam Cường", "P. Hợp Minh", "P. Nguyễn Phúc", "P. Yên Thịnh", "Xã Giới Phiên", "Xã Tuy Lộc", "Xã Âu Lâu"],
    "TX. Nghĩa Lộ": ["P. Tân An", "P. Trung Tâm", "P. Cầu Thia", "P. Pú Trạng", "Xã Nghĩa An", "Xã Nghĩa Lợi", "Xã Thanh Lương"],
    "Huyện Yên Bình": ["TT. Yên Bình", "TT. Thác Bà", "Xã Đại Đồng", "Xã Bảo Ái", "Xã Vũ Linh", "Xã Tân Hương"],
    "Huyện Trấn Yên": ["TT. Cổ Phúc", "Xã Báo Đáp", "Xã Minh Quân", "Xã Nga Quán", "Xã Hưng Khánh"],
    "Huyện Văn Yên": ["TT. Mậu A", "Xã Đông Cuông", "Xã Đại Phác", "Xã An Thịnh"],
    "Huyện Lục Yên": ["TT. Yên Thế", "Xã Liễu Đô", "Xã Minh Xuân", "Xã Khánh Hòa"],
    "Huyện Văn Chấn": ["TT. Sơn Thịnh", "TT. Nông Trường Trần Phú", "Xã Suối Giàng", "Xã Tú Lệ"],
    "Huyện Mù Cang Chải": ["TT. Mù Cang Chải", "Xã La Pán Tẩn", "Xã Chế Cu Nha"],
    "Huyện Trạm Tấu": ["TT. Trạm Tấu", "Xã Bản Công", "Xã Xà Hồ"]
  },
  "Hà Nội": {
    "Quận Hoàn Kiếm": ["P. Hàng Bạc", "P. Hàng Đào", "P. Hàng Trống", "P. Tràng Tiền", "P. Phan Chu Trinh", "P. Cửa Nam"],
    "Quận Ba Đình": ["P. Điện Biên", "P. Đội Cấn", "P. Kim Mã", "P. Giảng Võ", "P. Liễu Giai", "P. Quán Thánh"],
    "Quận Đống Đa": ["P. Láng Hạ", "P. Ô Chợ Dừa", "P. Trung Liệt", "P. Quang Trung", "P. Khâm Thiên"],
    "Quận Cầu Giấy": ["P. Dịch Vọng", "P. Dịch Vọng Hậu", "P. Mai Dịch", "P. Trung Hòa", "P. Yên Hòa", "P. Quan Hoa"],
    "Quận Hai Bà Trưng": ["P. Bạch Mai", "P. Bùi Thị Xuân", "P. Lê Đại Hành", "P. Minh Khai", "P. Vĩnh Tuy"],
    "Quận Thanh Xuân": ["P. Nhân Chính", "P. Khương Trung", "P. Thanh Xuân Trung", "P. Thượng Đình"],
    "Quận Tây Hồ": ["P. Bưởi", "P. Nhật Tân", "P. Quảng An", "P. Xuân La", "P. Thụy Khuê"],
    "Quận Nam Từ Liêm": ["P. Mỹ Đình 1", "P. Mỹ Đình 2", "P. Mễ Trì", "P. Cầu Diễn", "P. Trung Văn"],
    "Quận Hà Đông": ["P. Mộ Lao", "P. Văn Quán", "P. Hà Cầu", "P. Quang Trung", "P. Dương Nội"]
  },
  "TP. Hồ Chí Minh": {
    "Quận 1": ["P. Bến Nghé", "P. Bến Thành", "P. Đa Kao", "P. Tân Định", "P. Nguyễn Thái Bình"],
    "Quận 3": ["P. Võ Thị Sáu", "P. 1", "P. 2", "P. 4", "P. 9"],
    "Quận 5": ["P. 1", "P. 2", "P. 5", "P. 7", "P. 11"],
    "Quận 7": ["P. Tân Phong", "P. Tân Phú", "P. Phú Mỹ", "P. Tân Hưng"],
    "Quận 10": ["P. 1", "P. 2", "P. 12", "P. 14", "P. 15"],
    "Quận Bình Thạnh": ["P. 1", "P. 17", "P. 19", "P. 22", "P. 25"],
    "Quận Phú Nhuận": ["P. 1", "P. 7", "P. 9", "P. 10", "P. 15"],
    "TP. Thủ Đức": ["P. Thảo Điền", "P. An Phú", "P. Bình Thọ", "P. Linh Trung", "P. Hiệp Bình Chánh"]
  },
  "Đà Nẵng": {
    "Quận Hải Châu": ["P. Thạch Thang", "P. Hải Châu I", "P. Hòa Cường Bắc", "P. Nam Dương"],
    "Quận Sơn Trà": ["P. An Hải Bắc", "P. Phước Mỹ", "P. Mân Thái", "P. Thọ Quang"],
    "Quận Thanh Khê": ["P. Tân Chính", "P. Thạc Gián", "P. Xuân Hà", "P. Chính Gián"],
    "Quận Ngũ Hành Sơn": ["P. Mỹ An", "P. Khuê Mỹ", "P. Hòa Hải"]
  },
  "Hải Phòng": {
    "Quận Hồng Bàng": ["P. Hoàng Văn Thụ", "P. Minh Khai", "P. Phan Bội Châu"],
    "Quận Ngô Quyền": ["P. Lạch Tray", "P. Cầu Đất", "P. Đằng Giang"],
    "Quận Lê Chân": ["P. Cát Dài", "P. Hàng Kênh", "P. Dư Hàng"]
  },
  "Lào Cai": {
    "TP. Lào Cai": ["P. Cốc Lếu", "P. Kim Tân", "P. Pom Hán", "P. Bắc Cường", "P. Duyên Hải"],
    "TX. Sa Pa": ["P. Sa Pa", "P. Phan Si Păng", "P. Hàm Rồng", "Xã Tả Van", "Xã Lao Chải"]
  },
  "Phú Thọ": {
    "TP. Việt Trì": ["P. Gia Cẩm", "P. Tân Dân", "P. Tiên Cát", "P. Nông Trang", "P. Dữu Lâu"],
    "TX. Phú Thọ": ["P. Âu Cơ", "P. Hùng Vương", "P. Phong Châu"]
  },
  "Thái Nguyên": {
    "TP. Thái Nguyên": ["P. Hoàng Văn Thụ", "P. Phan Đình Phùng", "P. Quang Trung", "P. Tân Thịnh", "P. Gia Sàng"],
    "TP. Phổ Yên": ["P. Ba Hàng", "P. Hồng Tiến", "P. Đắc Sơn"]
  },
  "Quảng Ninh": {
    "TP. Hạ Long": ["P. Bãi Cháy", "P. Hồng Gai", "P. Hồng Hải", "P. Bạch Đằng", "P. Cao Thắng"],
    "TP. Cẩm Phả": ["P. Cẩm Trung", "P. Cẩm Thành", "P. Cẩm Tây"]
  },
  "Bắc Ninh": {
    "TP. Bắc Ninh": ["P. Suối Hoa", "P. Tiền An", "P. Ninh Xá", "P. Đại Phúc"],
    "TP. Từ Sơn": ["P. Đông Ngàn", "P. Đồng Nguyên", "P. Tân Hồng"]
  },
  "Cần Thơ": {
    "Quận Ninh Kiều": ["P. Tân An", "P. An Cư", "P. Xuân Khánh", "P. Cái Khế"],
    "Quận Cái Răng": ["P. Lê Bình", "P. Hưng Phú", "P. Ba Láng"]
  },
  "Lâm Đồng": {
    "TP. Đà Lạt": ["P. 1", "P. 2", "P. 3", "P. 4", "P. 8", "P. 10", "Xã Xuân Trường (Cầu Đất)"],
    "TP. Bảo Lộc": ["P. 1", "P. 2", "P. B'Lao", "P. Lộc Sơn"]
  },
  "Khánh Hòa": {
    "TP. Nha Trang": ["P. Lộc Thọ", "P. Vĩnh Hải", "P. Phước Hải", "P. Tân Lập", "P. Vĩnh Nguyên"],
    "TP. Cam Ranh": ["P. Cam Lộc", "P. Ba Ngòi", "P. Cam Lợi"]
  },
  "Nghệ An": {
    "TP. Vinh": ["P. Lê Mao", "P. Trường Thi", "P. Quang Trung", "P. Hưng Bình", "P. Bến Thủy"]
  },
  "Thừa Thiên Huế": {
    "TP. Huế": ["P. Vĩnh Ninh", "P. Phú Hội", "P. Phú Nhuận", "P. Thuận Lộc", "P. An Cựu"]
  },
  "Bình Dương": {
    "TP. Thủ Dầu Một": ["P. Phú Cường", "P. Hiệp Thành", "P. Chánh Nghĩa", "P. Phú Hòa"],
    "TP. Dĩ An": ["P. Dĩ An", "P. Đông Hòa", "P. An Bình"]
  }
};

document.addEventListener("DOMContentLoaded", function () {
  const citySel = document.getElementById("shipping_city");
  const distSel = document.getElementById("shipping_district");
  const wardSel = document.getElementById("shipping_ward");
  const addrInput = document.getElementById("shipping_address");
  const pickupToggle = document.getElementById("pickup_toggle");
  const addrFieldsWrap = document.getElementById("deliveryAddressWrap");

  if (!citySel || !distSel || !wardSel) return;

  const initCity = citySel.getAttribute("data-selected") || "";
  const initDist = distSel.getAttribute("data-selected") || "";
  const initWard = wardSel.getAttribute("data-selected") || "";

  const setOptions = (select, items, placeholder, selected) => {
    select.innerHTML = "";
    const opt0 = document.createElement("option");
    opt0.value = "";
    opt0.textContent = placeholder;
    select.appendChild(opt0);
    items.forEach((name) => {
      const opt = document.createElement("option");
      opt.value = name;
      opt.textContent = name;
      if (name === selected) opt.selected = true;
      select.appendChild(opt);
    });
  };

  setOptions(citySel, Object.keys(VN_LOCATIONS), "— Chọn Tỉnh / Thành phố —", initCity);

  const loadDistricts = (city, selectedDist = "", selectedWard = "") => {
    const districts = city && VN_LOCATIONS[city] ? Object.keys(VN_LOCATIONS[city]) : [];
    setOptions(distSel, districts, "— Chọn Quận / Huyện / Thị xã —", selectedDist);
    loadWards(city, selectedDist, selectedWard);
  };

  const loadWards = (city, dist, selectedWard = "") => {
    const wards = city && dist && VN_LOCATIONS[city]?.[dist] ? VN_LOCATIONS[city][dist] : [];
    setOptions(wardSel, wards, "— Chọn Phường / Xã —", selectedWard);
  };

  if (initCity) loadDistricts(initCity, initDist, initWard);

  citySel.addEventListener("change", () => loadDistricts(citySel.value));
  distSel.addEventListener("change", () => loadWards(citySel.value, distSel.value));

  // Toggle "Nhận tại quầy"
  const syncPickup = () => {
    if (!pickupToggle || !addrFieldsWrap) return;
    const isPickup = pickupToggle.checked;
    addrFieldsWrap.style.display = isPickup ? "none" : "grid";
    [citySel, distSel, wardSel, addrInput].forEach((el) => {
      if (el) el.required = !isPickup;
    });
  };
  if (pickupToggle) {
    pickupToggle.addEventListener("change", syncPickup);
    syncPickup();
  }

  // Strict Vietnamese phone validation (live feedback)
  const phoneInput = document.getElementById("shipping_phone");
  const phoneHint = document.getElementById("phoneHint");
  const vnPhoneRegex = /^0[35789][0-9]{8}$/;
  if (phoneInput) {
    const checkPhone = () => {
      const cleaned = phoneInput.value.replace(/\D/g, "").slice(0, 10);
      phoneInput.value = cleaned;
      if (cleaned.length === 0) {
        if (phoneHint) {
          phoneHint.textContent = "Nhập đúng 10 số bắt đầu bằng 03, 05, 07, 08 hoặc 09.";
          phoneHint.style.color = "";
        }
        phoneInput.setCustomValidity("");
      } else if (!vnPhoneRegex.test(cleaned)) {
        if (phoneHint) {
          phoneHint.textContent = "SĐT chưa hợp lệ (" + cleaned.length + "/10 số). VD: 0395367117";
          phoneHint.style.color = "#a63232";
        }
        phoneInput.setCustomValidity("Vui lòng nhập đúng số điện thoại Việt Nam gồm 10 chữ số.");
      } else {
        if (phoneHint) {
          phoneHint.textContent = "✓ Số điện thoại hợp lệ.";
          phoneHint.style.color = "#256f49";
        }
        phoneInput.setCustomValidity("");
      }
    };
    phoneInput.addEventListener("input", checkPhone);
    if (phoneInput.value) checkPhone();
  }

  // Clickable QR Lightbox Modal
  const qrTrigger = document.getElementById("openQrModal");
  const qrModal = document.getElementById("qrModal");
  const qrClose = document.getElementById("closeQrModal");
  const qrDone = document.getElementById("qrPaidDone");
  const copyBtn = document.getElementById("copyTransferContent");

  const openModal = () => qrModal && qrModal.classList.add("is-open");
  const closeModal = () => qrModal && qrModal.classList.remove("is-open");

  if (qrTrigger) qrTrigger.addEventListener("click", openModal);
  if (qrClose) qrClose.addEventListener("click", closeModal);
  if (qrModal) {
    qrModal.addEventListener("click", (e) => {
      if (e.target === qrModal) closeModal();
    });
  }
  if (qrDone) {
    qrDone.addEventListener("click", () => {
      const codeInput = document.getElementById("payment_code");
      if (codeInput && !codeInput.value.trim()) {
        codeInput.focus();
      }
      closeModal();
    });
  }
  if (copyBtn) {
    copyBtn.addEventListener("click", () => {
      const phone = (phoneInput?.value || "").trim() || "SDT";
      const txt = "22CF " + phone;
      const el = document.getElementById("qrTransferText");
      if (el) el.textContent = txt;
      navigator.clipboard?.writeText(txt).then(() => {
        copyBtn.innerHTML = '<i class="fa-solid fa-check"></i> Đã copy!';
        setTimeout(() => {
          copyBtn.innerHTML = '<i class="fa-regular fa-copy"></i> Copy nội dung';
        }, 1800);
      });
    });
  }
  // Keep transfer text synced with phone
  if (phoneInput) {
    phoneInput.addEventListener("input", () => {
      const el = document.getElementById("qrTransferText");
      const preview = document.getElementById("inlineTransferText");
      const txt = "22CF " + (phoneInput.value || "[SĐT của bạn]");
      if (el) el.textContent = txt;
      if (preview) preview.textContent = txt;
    });
  }
});
