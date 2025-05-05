<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Billing Report Template</title>
   
  </head>
  <body>
    <table
      cellpadding="0"
      cellspacing="0"
      width="700px"
      align="center"
      style="
        font-family: 'DejaVu Sans', sans-serif;
        font-style: 14px;
        border: 1px solid #eeeeee;
        padding: 15px;
        border-bottom: 0;
      "
    >
      <tr>
        <td colspan="3" style="text-align: center">
          <img
            class="logo"
            src="{{public_path('assets/images/logo.png')}}"
            alt="Website Logo"
            style="width: 120px; height: 90px"
          />
        </td>
      </tr>
      <tr>
        <td colspan="2" style="padding-bottom: 20px;">
          <p style="margin-bottom: 8px;"><strong style="border-bottom: 3px solid #d6b882; padding-bottom: 4px;">Billing Report</strong></p>
          <!-- <div
            style="
              background-color: #d6b882;
              height: 3px;
              width: 80px;
              margin-bottom: 20px;
              border-radius: 4px;
            "
          ></div> -->
        </td>
        <td>
          <p>Date : <span>24-04-2025</span></p>
        </td>
      </tr>
      <tr style="padding-top: 15px;">
        <td
          colspan="1"
          style="
            background-color: #eaf0ff;
            padding-left: 10px;
            width: 33.3%;
            border-radius: 5px;
            border: 1px solid #cecece;
          "
        >
          <table>
            <tr>
              <td>
                <img
                  src="{{public_path('assets/images/money.svg')}}"
                  alt="Cash Icon"
                />
              </td>
              <td style="padding-left: 10px; padding-top: 10px; ">
                <p style="margin-bottom: 10px; margin-top: 0px">Cash</p>
                <p style="margin-bottom: 5px; margin-top: 5px"> <span>₹</span> 1000</p>
              </td>
            </tr>
          </table>
        </td>
        <td
          colspan="1"
          style="
            background-color: #fff3dd;
            padding-left: 10px;
            width: 33.3%;
            border-radius: 5px;
            border: 1px solid #cecece;
          "
        >
          <table>
            <tr>
              <td>
                <img
                  src="{{public_path('assets/images/card.svg')}}"
                  alt="Cash Icon"
                />
              </td>
              <td style="padding-left: 10px; padding-top: 10px">
                <p style="margin-bottom: 10px; margin-top: 0px">Card</p>
                <p style="margin-bottom: 5px; margin-top: 5px"><span>₹</span> 1000</p>
              </td>
            </tr>
          </table>
        </td>
        <td
          colspan="1"
          style="
            background-color: #ecffe5;
            padding-left: 10px;
            width: 33.3%;
            border-radius: 5px;
            border: 1px solid #cecece;
           
          "
        >
          <table>
            <tr>
              <td>
                <img
                  src="{{public_path('assets/images/upi.svg')}}"
                  alt="Cash Icon"
                />
              </td>
              <td style="padding-left: 10px; padding-top: 10px">
                <p style="margin-bottom: 10px; margin-top: 0px">UPI</p>
                <p style="margin-bottom: 5px; margin-top: 5px"> <span>₹</span> 1000</p>
              </td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td colspan="3" style="padding-bottom: 20px;">
          <p style="margin-bottom: 8px"><strong style="border-bottom: 3px solid #d6b882; padding-bottom: 4px;">Payment Summary</strong></p>
        </td>
      </tr>
      <tr>
        <td
          colspan="1"
          style="
            background-color: #ecffe5;
            padding-left: 10px;
            width: 33.3%;
            border-radius: 5px;
            border: 1px solid #cecece;
          "
        >
          <table>
            <tr>
              <td>
                <img
                  src="{{public_path('assets/images/total-credit.svg')}}"
                  alt="Cash Icon"
                />
              </td>
              <td style="padding-left: 10px; padding-top: 10px">
                <p style="margin-bottom: 10px; margin-top: 0px">Total Credit</p>
                <p style="margin-bottom: 5px; margin-top: 5px"> <span>₹</span> 1000</p>
              </td>
            </tr>
          </table>
        </td>
        <td
          colspan="1"
          style="
            background-color: #eaf0ff;
            padding-left: 10px;
            width: 33.3%;
            border-radius: 5px;
            border: 1px solid #cecece;
          "
        >
          <table>
            <tr>
              <td>
                <img
                  src="{{public_path('assets/images/total-expense.svg')}}"
                  alt="Cash Icon"
                />
              </td>
              <td style="padding-left: 10px; padding-top: 10px">
                <p style="margin-bottom: 10px; margin-top: 0px">Total Expense</p>
                <p style="margin-bottom: 5px; margin-top: 5px"> <span>₹</span> 1000</p>
              </td>
            </tr>
          </table>
        </td>
        <td
          colspan="1"
          style="
            background-color: #fff3dd;
            padding-left: 10px;
            width: 33.3%;
            border-radius: 5px;
            border: 1px solid #cecece;
          "
        >
          <table>
            <tr>
              <td>
                <img
                  src="{{public_path('assets/images/total-closing.svg')}}"
                  alt="Cash Icon"
                />
              </td>
              <td style="padding-left: 10px; padding-top: 10px">
                <p style="margin-bottom: 10px; margin-top: 0px">Total Closing Balance  </p>
                <p style="margin-bottom: 5px; margin-top: 5px"> <span>₹</span> 1000</p>
              </td>
            </tr>
          </table>
        </td>
      </tr>
      <tr>
        <td colspan="3">
          <p style="margin-bottom: 8px"><strong style="border-bottom: 3px solid #d6b882; padding-bottom: 4px;">Petty Cash</strong></p>
        </td>
      </tr>
      <tr>
        <table
          cellpadding="1"
          cellspacing="0"
          width="700px"
          align="center"
          style="
            font-family: 'DejaVu Sans', sans-serif;
            font-style: 14px;
            border: 1px solid #eeeeee;
            padding: 15px;
            border-top: 0;
            padding-top: 0;
          "
        >
          <tr style="text-align: left;">
            <th style="border: 1px solid #000; padding: 8px;border-bottom: 0;border-right: 0;">#S.NO.</th>
            <th style="border: 1px solid #000; padding: 8px;border-bottom: 0;border-right: 0;">Amount</th>
            <th style="border: 1px solid #000; padding: 8px;border-bottom: 0;border-right: 0;">Payment Type</th>
            <th style="border: 1px solid #000; padding: 8px;border-bottom: 0;">Remark</th>
          </tr>
          <tr>
            <td style="border: 1px solid #000; padding: 8px;border-bottom: 0;border-right: 0;">1</td>
            <td style="border: 1px solid #000; padding: 8px;border-bottom: 0;border-right: 0;"> <span>₹</span> 500</td>
            <td style="border: 1px solid #000; padding: 8px;border-bottom: 0;border-right: 0;">Cash</td>
            <td style="border: 1px solid #000; padding: 8px;border-bottom: 0;">Gurmeet</td>
          </tr>
          <tr>
            <td style="border: 1px solid #000; padding: 8px;border-right: 0;">2</td>
            <td style="border: 1px solid #000; padding: 8px;border-right: 0;"> <span>₹</span> 1000</td>
            <td style="border: 1px solid #000; padding: 8px;border-right: 0;">Cash</td>
            <td style="border: 1px solid #000; padding: 8px;">Navneet</td>
          </tr>
        </table>
      </tr>
    </table>
  </body>
</html>
 